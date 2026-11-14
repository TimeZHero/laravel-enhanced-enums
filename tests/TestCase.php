<?php

declare(strict_types=1);

namespace TimeZHero\EnhancedEnums\Tests;

use Illuminate\Foundation\Application;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app->useLangPath(__DIR__.'/lang');
    }
}
