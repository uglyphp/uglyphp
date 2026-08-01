<?php

declare(strict_types=1);

namespace UglyPHP\Facades;

use Illuminate\Support\Facades\Facade;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\Style;
use UglyPHP\StyleFactory;

/**
 * @method static Style make()
 * @method static StyleRegistry registry()
 * @method static void sources(array<int, callable|string> $sources)
 *
 * @see StyleFactory
 */
final class Ugly extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StyleFactory::class;
    }
}
