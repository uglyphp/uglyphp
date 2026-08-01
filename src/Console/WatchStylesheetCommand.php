<?php

declare(strict_types=1);

namespace UglyPHP\Console;

use FilesystemIterator;
use Illuminate\Console\Command;
use Illuminate\Contracts\Config\Repository;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * Rebuild the stylesheet whenever the watched paths change.
 *
 * A dependency-free poll loop: it fingerprints the configured watch paths (their
 * files' modification times) and re-runs ugly:build when the fingerprint moves.
 * Keeps UglyPHP free of an external file-watcher; cancel with Ctrl-C.
 */
final class WatchStylesheetCommand extends Command
{
    protected $signature = 'ugly:watch
        {--output= : File path to write the compiled stylesheet to (overrides config)}
        {--interval=1 : Seconds to wait between change checks}';

    protected $description = 'Watch the configured paths and rebuild the stylesheet on change';

    public function handle(Repository $config): int
    {
        $interval = max(1, (int) $this->option('interval'));

        /** @var array<int, string> $watch */
        $watch = $config->get('uglyphp.build.watch', ['app', 'resources']);
        $paths = array_map(static fn (string $path): string => base_path($path), $watch);

        $this->info('Watching for changes… press Ctrl-C to stop.');
        $this->rebuild();

        $running = true;

        if (function_exists('pcntl_signal')) {
            pcntl_async_signals(true);
            pcntl_signal(SIGINT, static function () use (&$running): void {
                $running = false;
            });
        }

        $fingerprint = $this->fingerprint($paths);

        while ($running) {
            sleep($interval);

            $next = $this->fingerprint($paths);

            if ($next !== $fingerprint) {
                $fingerprint = $next;
                $this->rebuild();
            }
        }

        return self::SUCCESS;
    }

    private function rebuild(): void
    {
        $options = [];

        /** @var string|null $output */
        $output = $this->option('output');

        if ($output !== null && $output !== '') {
            $options['--output'] = $output;
        }

        $this->call(BuildStylesheetCommand::class, $options);
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function fingerprint(array $paths): string
    {
        $parts = [];

        foreach ($paths as $path) {
            if (! is_dir($path)) {
                continue;
            }

            /** @var iterable<SplFileInfo> $files */
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
            );

            foreach ($files as $file) {
                if ($file->isFile()) {
                    $parts[] = $file->getPathname().':'.$file->getMTime();
                }
            }
        }

        sort($parts);

        return hash('xxh128', implode('|', $parts));
    }
}
