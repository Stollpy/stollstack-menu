<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu;

use Illuminate\Support\ServiceProvider;
use StollStack\Feature\Contracts\MenuRegistrar;

class MenuServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/stollstack-menu.php', 'stollstack-menu');

        $this->app->singleton(MenuRegistry::class);
        $this->app->bind(MenuRegistrar::class, MenuRegistry::class);

        $this->app->singleton(MenuDirector::class, function ($app) {
            return new MenuDirector($app->make(MenuRegistry::class));
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/stollstack-menu.php' => config_path('stollstack-menu.php'),
            ], 'stollstack-menu-config');

            $this->publishes([
                __DIR__.'/../skills/' => base_path(config('stollstack.skills_path', '.cursor/skills')),
            ], 'stollstack-skills');
        }
    }
}
