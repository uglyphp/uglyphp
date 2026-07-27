<?php

declare(strict_types=1);

namespace UglyPHP\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use UglyPHP\UglyPHPServiceProvider;

abstract class TestCase extends Orchestra
{
    /** @return array<class-string> */
    protected function getPackageProviders($app): array
    {
        return [UglyPHPServiceProvider::class];
    }
}
