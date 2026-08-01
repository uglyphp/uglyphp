<?php

declare(strict_types=1);

namespace UglyPHP\Console;

use Illuminate\Console\Command;

/**
 * Scaffold the UglyPHP blueprint into an application.
 *
 * Publishes the config, generates an AppDesign design-system class (extending
 * UglyPHP's DesignSystem base), and wires a RouteStyleSource so `ugly:build` can
 * collect the app's CSS. With --example it also stubs a sample controller + view
 * demonstrating the controller → view-model → logic-free Blade pattern.
 *
 * Idempotent: existing files are left untouched unless --force is given.
 */
final class InstallCommand extends Command
{
    protected $signature = 'ugly:install {--force : Overwrite files that already exist} {--example : Also scaffold an example controller and view}';

    protected $description = 'Scaffold the UglyPHP blueprint: config, an AppDesign class, and route-based build wiring';

    public function handle(): int
    {
        $this->components->info('Installing the UglyPHP blueprint…');

        $this->publishConfig();
        $this->scaffoldDesign();

        if ($this->option('example')) {
            $this->scaffoldExample();
        }

        $this->newLine();
        $this->components->info('Done. Next steps:');
        $this->line('  1. Add your brand to app/Design/AppDesign.php');
        $this->line("  2. List your pages in config/uglyphp.php under 'sources' (RouteStyleSource::routes([...]))");
        $this->line('  3. Run: php artisan ugly:build');

        return self::SUCCESS;
    }

    private function publishConfig(): void
    {
        if (file_exists(config_path('uglyphp.php')) && ! $this->option('force')) {
            $this->components->twoColumnDetail('config/uglyphp.php', '<fg=yellow>exists, skipped</>');

            return;
        }

        $this->callSilently('vendor:publish', ['--tag' => 'uglyphp-config', '--force' => (bool) $this->option('force')]);
        $this->components->twoColumnDetail('config/uglyphp.php', '<fg=green>published</>');
    }

    private function scaffoldDesign(): void
    {
        $path = app_path('Design/AppDesign.php');

        $this->writeStub(
            stub: 'design.stub',
            path: $path,
            replacements: ['{{ namespace }}' => $this->appNamespace().'Design'],
            label: 'app/Design/AppDesign.php',
        );

        $this->hintSourceWiring();
    }

    private function scaffoldExample(): void
    {
        $this->writeStub(
            stub: 'controller.stub',
            path: app_path('Http/Controllers/HomeController.php'),
            replacements: [
                '{{ namespace }}' => $this->appNamespace().'Http\\Controllers',
                '{{ designNamespace }}' => rtrim($this->appNamespace(), '\\').'\\Design',
            ],
            label: 'app/Http/Controllers/HomeController.php',
        );

        $this->writeStub(
            stub: 'view.stub',
            path: resource_path('views/home.blade.php'),
            replacements: [],
            label: 'resources/views/home.blade.php',
        );
    }

    /**
     * @param  array<string, string>  $replacements
     */
    private function writeStub(string $stub, string $path, array $replacements, string $label): void
    {
        if (file_exists($path) && ! $this->option('force')) {
            $this->components->twoColumnDetail($label, '<fg=yellow>exists, skipped</>');

            return;
        }

        $contents = (string) file_get_contents($this->stubPath($stub));
        $contents = strtr($contents, $replacements);

        $directory = dirname($path);

        if (! is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        file_put_contents($path, $contents);
        $this->components->twoColumnDetail($label, '<fg=green>created</>');
    }

    private function hintSourceWiring(): void
    {
        $this->newLine();
        $this->components->bulletList([
            "Add your pages to config/uglyphp.php:\n".
            "    'sources' => [\n".
            "        UglyPHP\\Registry\\RouteStyleSource::routes(['home']),\n".
            '    ],',
        ]);
    }

    private function stubPath(string $name): string
    {
        return __DIR__.'/../../stubs/'.$name;
    }

    private function appNamespace(): string
    {
        // "App\" by default; respects a customized root namespace.
        $namespace = $this->laravel->getNamespace();

        return str_ends_with($namespace, '\\') ? $namespace : $namespace.'\\';
    }
}
