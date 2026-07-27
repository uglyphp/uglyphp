<?php

declare(strict_types=1);

namespace UglyPHP\Console;

use Illuminate\Console\Command;
use UglyPHP\Compilation\StylesheetCompiler;
use UglyPHP\Registry\StyleRegistry;

/**
 * Compile the collected styles into a single stylesheet.
 *
 * In the current phase this emits whatever has been registered programmatically
 * during the command's boot. It is the seam a later phase (template scanning)
 * fills so a full app build can be produced from the CLI.
 */
final class CompileStylesheetCommand extends Command
{
    protected $signature = 'ugly:compile {--output= : File path to write the compiled stylesheet to}';

    protected $description = 'Compile the collected UglyPHP styles into a single stylesheet';

    public function handle(StyleRegistry $registry, StylesheetCompiler $compiler): int
    {
        if ($registry->isEmpty()) {
            $this->warn('No styles were registered — nothing to compile.');

            return self::SUCCESS;
        }

        /** @var string|null $output */
        $output = $this->option('output');

        if ($output === null || $output === '') {
            $this->line($compiler->fromRegistry($registry));

            return self::SUCCESS;
        }

        $bytes = $compiler->writeTo($output, $registry);

        $this->info(sprintf('Wrote %d style(s) (%d bytes) to %s', $registry->count(), $bytes, $output));

        return self::SUCCESS;
    }
}
