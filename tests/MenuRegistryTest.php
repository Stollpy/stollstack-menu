<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu\Tests;

use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\Menu\MenuRegistry;

class MenuRegistryTest extends TestCase
{
    private MenuRegistry $registry;

    protected function setUp(): void
    {
        parent::setUp();
        $this->registry = $this->app->make(MenuRegistry::class);
    }

    #[Test]
    public function register_adds_items(): void
    {
        $this->registry->register('main', 'item-a', 'item-b');

        $this->assertCount(2, $this->registry->getItems('main'));
    }

    #[Test]
    public function get_items_returns_items_for_a_section(): void
    {
        $this->registry->register('main', 'item-a');
        $this->registry->register('system', 'item-b');

        $this->assertSame(['item-a'], $this->registry->getItems('main'));
        $this->assertSame(['item-b'], $this->registry->getItems('system'));
    }

    #[Test]
    public function get_items_returns_empty_array_for_unknown_section(): void
    {
        $this->assertSame([], $this->registry->getItems('nonexistent'));
    }

    #[Test]
    public function all_returns_all_sections(): void
    {
        $this->registry->register('main', 'item-a');
        $this->registry->register('system', 'item-b');

        $all = $this->registry->all();

        $this->assertArrayHasKey('main', $all);
        $this->assertArrayHasKey('system', $all);
    }
}
