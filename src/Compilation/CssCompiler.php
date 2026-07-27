<?php

declare(strict_types=1);

namespace UglyPHP\Compilation;

use UglyPHP\StyleDefinition;

final class CssCompiler
{
    public function compile(string $className, StyleDefinition $definition): string
    {
        if ($definition->isEmpty()) {
            return '';
        }

        $blocks = [];

        if ($definition->declarations !== []) {
            $blocks[] = $this->compileRule('.'.$className, $definition->declarations);
        }

        foreach ($definition->states as $selector => $declarations) {
            $blocks[] = $this->compileRule('.'.$className.$selector, $declarations);
        }

        foreach ($definition->media as $query => $mediaDefinition) {
            $rules = [];

            if ($mediaDefinition['declarations'] !== []) {
                $rules[] = $this->indent($this->compileRule('.'.$className, $mediaDefinition['declarations']));
            }

            foreach ($mediaDefinition['states'] as $selector => $declarations) {
                $rules[] = $this->indent($this->compileRule('.'.$className.$selector, $declarations));
            }

            if ($rules !== []) {
                $blocks[] = sprintf("@media %s {\n%s\n}", $query, implode("\n\n", $rules));
            }
        }

        return implode("\n\n", $blocks)."\n";
    }

    /** @param array<string, string> $declarations */
    private function compileRule(string $selector, array $declarations): string
    {
        $lines = array_map(
            static fn (string $value, string $property): string => sprintf('    %s: %s;', $property, $value),
            $declarations,
            array_keys($declarations),
        );

        return sprintf("%s {\n%s\n}", $selector, implode("\n", $lines));
    }

    private function indent(string $css): string
    {
        return '    '.str_replace("\n", "\n    ", $css);
    }
}
