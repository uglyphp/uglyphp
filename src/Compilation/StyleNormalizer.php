<?php

declare(strict_types=1);

namespace UglyPHP\Compilation;

use UglyPHP\StyleDefinition;

final class StyleNormalizer
{
    /**
     * @param  array<string, string>  $declarations
     * @param  array<string, array<string, string>>  $states
     * @param  array<string, array{declarations: array<string, string>, states: array<string, array<string, string>>}>  $media
     */
    public function normalize(array $declarations, array $states = [], array $media = []): StyleDefinition
    {
        ksort($declarations, SORT_STRING);
        ksort($states, SORT_STRING);

        foreach ($states as &$stateDeclarations) {
            ksort($stateDeclarations, SORT_STRING);
        }
        unset($stateDeclarations);

        ksort($media, SORT_STRING);
        foreach ($media as &$mediaDefinition) {
            ksort($mediaDefinition['declarations'], SORT_STRING);
            ksort($mediaDefinition['states'], SORT_STRING);

            foreach ($mediaDefinition['states'] as &$stateDeclarations) {
                ksort($stateDeclarations, SORT_STRING);
            }
            unset($stateDeclarations);
        }
        unset($mediaDefinition);

        return new StyleDefinition($declarations, $states, $media);
    }
}
