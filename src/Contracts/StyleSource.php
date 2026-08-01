<?php

declare(strict_types=1);

namespace UglyPHP\Contracts;

use UglyPHP\StyleFactory;

/**
 * A class that builds and registers styles so their CSS is collected at build
 * time.
 *
 * Implementations declare the styles an application uses by building them through
 * the given factory and calling ->register() on each. The build command runs every
 * registered source, letting the shared registry collect and deduplicate the CSS
 * into a single stylesheet — the execution-based equivalent of a utility scan.
 */
interface StyleSource
{
    /**
     * Build the styles this source contributes and register each one.
     */
    public function register(StyleFactory $factory): void;
}
