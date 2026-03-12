<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu\Tests;

use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\Menu\Components\MenuItem;

class MenuItemTest extends TestCase
{
    #[Test]
    public function make_creates_item_with_correct_data(): void
    {
        $item = MenuItem::make(
            label: 'Dashboard',
            icon: 'home',
            href: '/dashboard',
            badge: '3',
            badgeVariant: 'danger',
        );

        $data = $item->getData();

        $this->assertSame('Dashboard', $data->label);
        $this->assertSame('home', $data->icon);
        $this->assertSame('/dashboard', $data->href);
        $this->assertSame('3', $data->badge);
        $this->assertSame('danger', $data->badgeVariant);
    }

    #[Test]
    public function to_array_returns_expected_structure(): void
    {
        $item = MenuItem::make(label: 'Home', icon: 'home', href: '/home');

        $array = $item->toArray();

        $this->assertSame('Home', $array['label']);
        $this->assertSame('home', $array['icon']);
        $this->assertSame('/home', $array['href']);
        $this->assertArrayHasKey('isActive', $array);
        $this->assertFalse($array['hasChildren']);
        $this->assertSame([], $array['children']);
    }

    #[Test]
    public function is_active_matches_current_path(): void
    {
        $this->get('/dashboard');

        $active = MenuItem::make(label: 'Dashboard', icon: 'home', href: '/dashboard');
        $inactive = MenuItem::make(label: 'Settings', icon: 'settings', href: '/settings');

        $this->assertTrue($active->toArray()['isActive']);
        $this->assertFalse($inactive->toArray()['isActive']);
    }
}
