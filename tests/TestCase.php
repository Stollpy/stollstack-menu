<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu\Tests;

use Orchestra\Testbench\TestCase as OrchestraTestCase;
use StollStack\Feature\FeatureServiceProvider;
use StollStack\Feature\Menu\MenuServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            FeatureServiceProvider::class,
            MenuServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('stollstack.role_checker', \StollStack\Feature\Auth\SpatieRoleChecker::class);
    }
}
