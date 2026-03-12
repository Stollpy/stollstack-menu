<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu\Tests;

use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\Menu\Components\MenuItem;
use StollStack\Feature\Menu\MenuBuilder;
use StollStack\Feature\Menu\MenuDirector;
use StollStack\Feature\Menu\MenuRegistry;

class MenuDirectorTest extends TestCase
{
    private MenuDirector $director;

    private MenuRegistry $registry;

    protected function setUp(): void
    {
        parent::setUp();
        $this->registry = $this->app->make(MenuRegistry::class);
        $this->director = $this->app->make(MenuDirector::class);
    }

    #[Test]
    public function main_menu_returns_items_from_registry(): void
    {
        $item = MenuItem::make(label: 'Dashboard', icon: 'home', href: '/');
        $this->registry->register('main', $item);

        $result = $this->director->mainMenu();

        $this->assertCount(1, $result);
        $this->assertSame('Dashboard', $result[0]['label']);
    }

    #[Test]
    public function system_menu_returns_items_from_registry(): void
    {
        $item = MenuItem::make(label: 'Settings', icon: 'settings', href: '/settings');
        $this->registry->register('system', $item);

        $result = $this->director->systemMenu();

        $this->assertCount(1, $result);
        $this->assertSame('Settings', $result[0]['label']);
    }

    #[Test]
    public function manual_register_overrides_registry(): void
    {
        $item = MenuItem::make(label: 'From Registry', icon: 'home', href: '/');
        $this->registry->register('main', $item);

        $builder = MenuBuilder::make('main');
        $override = MenuItem::make(label: 'Override', icon: 'star', href: '/override');
        $builder->addItem($override);

        $this->director->register('main', $builder);

        $result = $this->director->mainMenu();

        $this->assertCount(1, $result);
        $this->assertSame('Override', $result[0]['label']);
    }

    #[Test]
    public function all_returns_both_menus(): void
    {
        $mainItem = MenuItem::make(label: 'Dashboard', icon: 'home', href: '/');
        $systemItem = MenuItem::make(label: 'Settings', icon: 'settings', href: '/settings');
        $this->registry->register('main', $mainItem);
        $this->registry->register('system', $systemItem);

        $all = $this->director->all();

        $this->assertArrayHasKey('main', $all);
        $this->assertArrayHasKey('system', $all);
        $this->assertCount(1, $all['main']);
        $this->assertCount(1, $all['system']);
    }
}
