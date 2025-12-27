<?php

namespace TimeZHero\EnhancedEnums\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Define environment setup.
     *
     * @param  \Illuminate\Foundation\Application  $app
     */
    protected function defineEnvironment($app): void
    {
        // Set up translation paths for testing
        $app['path.lang'] = __DIR__.'/lang';
    }
}
