<?php

declare(strict_types=1);

namespace UglyPHP\Compilation;

use UglyPHP\Registry\StyleRegistry;

/**
 * Aggregates the styles collected in a StyleRegistry into a single stylesheet.
 *
 * Deduplication is already guaranteed by the registry's hash keys, so this
 * compiler simply renders each collected style once (via CssCompiler) and joins
 * the results.
 */
final readonly class StylesheetCompiler
{
    public function __construct(
        private CssCompiler $compiler = new CssCompiler,
    ) {}

    public function fromRegistry(StyleRegistry $registry): string
    {
        $blocks = [];

        foreach ($registry->all() as $entry) {
            $css = $this->compiler->compile($entry['className'], $entry['definition']);

            if ($css !== '') {
                $blocks[] = rtrim($css, "\n");
            }
        }

        if ($blocks === []) {
            return '';
        }

        return implode("\n\n", $blocks)."\n";
    }

    /**
     * Write the collected stylesheet to a file, creating the directory if needed.
     * Returns the number of bytes written.
     */
    public function writeTo(string $path, StyleRegistry $registry): int
    {
        $css = $this->fromRegistry($registry);

        $directory = dirname($path);

        if (! is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $bytes = file_put_contents($path, $css);

        return $bytes === false ? 0 : $bytes;
    }
}
