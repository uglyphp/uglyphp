<?php

declare(strict_types=1);

namespace UglyPHP\Console;

use Illuminate\Console\Command;
use Illuminate\Contracts\Config\Repository;
use UglyPHP\Compilation\StylesheetCompiler;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Registry\StyleSourceCollector;

/**
 * Build the full stylesheet by running the registered style sources.
 *
 * Where ugly:compile emits whatever is already in the registry, ugly:build is the
 * complete entry point: it runs every configured source so their styles are
 * collected and deduplicated, then writes the result to one file. This is the
 * execution-based equivalent of scanning a project for used utilities.
 */
final class BuildStylesheetCommand extends Command
{
    protected $signature = 'ugly:build {--output= : File path to write the compiled stylesheet to (overrides config)}';

    protected $description = 'Run the registered style sources and compile them into a single stylesheet';

    public function handle(
        StyleSourceCollector $collector,
        StyleRegistry $registry,
        StylesheetCompiler $compiler,
        Repository $config,
    ): int {
        if ($collector->isEmpty()) {
            $this->warn('No style sources are registered — nothing to build. Add sources under [uglyphp.sources].');

            return self::SUCCESS;
        }

        // Start from a clean registry so the build reflects only the sources.
        $registry->flush();
        $collector->collect();

        if ($registry->isEmpty()) {
            $this->warn('The registered sources produced no styles — nothing to build.');

            return self::SUCCESS;
        }

        $output = $this->resolveOutputPath($config);
        $bytes = $compiler->writeTo($output, $registry);

        $this->info(sprintf('Wrote %d style(s) (%d bytes) to %s', $registry->count(), $bytes, $output));

        return self::SUCCESS;
    }

    private function resolveOutputPath(Repository $config): string
    {
        /** @var string|null $option */
        $option = $this->option('output');

        $path = ($option !== null && $option !== '')
            ? $option
            : (string) $config->get('uglyphp.build.output', 'resources/css/ugly.css');

        return $this->isAbsolute($path) ? $path : base_path($path);
    }

    private function isAbsolute(string $path): bool
    {
        return str_starts_with($path, '/') || (bool) preg_match('#^[A-Za-z]:[\\\\/]#', $path);
    }
}
