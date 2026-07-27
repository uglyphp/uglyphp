<?php

declare(strict_types=1);

namespace UglyPHP\Support;

use InvalidArgumentException;

final class CssSelectorValidator
{
    /** Pseudo-class / pseudo-element selectors, e.g. :hover, ::before, :nth-child(2n). */
    private const PSEUDO_PATTERN = '/^:{1,2}[a-zA-Z][a-zA-Z0-9-]*(?:\([^{};]*\))?$/';

    /** The directional attribute selectors used for RTL/LTR theming. */
    private const DIRECTION_PATTERN = '/^\[dir=(?:rtl|ltr)\]$/';

    public function validate(string $selector): string
    {
        $selector = trim($selector);

        if (
            preg_match(self::PSEUDO_PATTERN, $selector) !== 1
            && preg_match(self::DIRECTION_PATTERN, $selector) !== 1
        ) {
            throw new InvalidArgumentException(sprintf('Invalid CSS state selector [%s].', $selector));
        }

        return $selector;
    }
}
