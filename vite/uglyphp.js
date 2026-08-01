import { spawn } from 'node:child_process';

/**
 * Vite plugin for UglyPHP.
 *
 * Runs `php artisan ugly:build` when the dev server starts, before a production
 * build, and whenever a watched file changes — so the compiled stylesheet stays
 * fresh and flows through Vite's normal pipeline. UglyPHP styles are typed PHP
 * that must be executed (not scanned), so the build is delegated to Artisan.
 *
 * @param {object} [options]
 * @param {string} [options.php] - PHP binary to invoke (default: "php").
 * @param {string[]} [options.artisan] - Artisan entry args (default: ["artisan"]).
 * @param {string} [options.output] - Passed through as `--output` to ugly:build.
 * @param {RegExp} [options.watch] - Files whose changes trigger a rebuild
 *   (default: PHP and Blade files).
 * @returns {import('vite').Plugin}
 */
export default function ugly(options = {}) {
  const php = options.php ?? 'php';
  const artisan = options.artisan ?? ['artisan'];
  const watch = options.watch ?? /\.(php|blade\.php)$/;

  const build = () =>
    new Promise((resolve) => {
      const args = [...artisan, 'ugly:build'];

      if (options.output) {
        args.push('--output', options.output);
      }

      const child = spawn(php, args, { stdio: 'inherit' });
      // Never fail the Vite build on a styling error — log and continue.
      child.on('close', () => resolve());
      child.on('error', () => resolve());
    });

  return {
    name: 'uglyphp',

    async buildStart() {
      await build();
    },

    async handleHotUpdate({ file, server }) {
      if (watch.test(file)) {
        await build();
        server.ws.send({ type: 'full-reload' });
      }
    },
  };
}
