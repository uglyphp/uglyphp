<?php

declare(strict_types=1);

namespace UglyPHP\Tests\Fixtures;

use UglyPHP\Contracts\StyleSource;
use UglyPHP\StyleFactory;

final class ButtonStyleSource implements StyleSource
{
    public function register(StyleFactory $factory): void
    {
        $factory->make()->background('#6d4aff')->color('#ffffff')->register();
    }
}
