<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu\Tests;

use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\Menu\Components\MenuGroup;
use StollStack\Feature\Menu\Components\MenuItem;

class MenuGroupTest extends TestCase
{
    #[Test]
    public function add_and_remove_children(): void
    {
        $group = MenuGroup::make(label: 'Admin', icon: 'admin');
        $child = MenuItem::make(label: 'Users', icon: 'people', href: '/users');

        $group->add($child);
        $this->assertTrue($group->hasChildren());
        $this->assertCount(1, $group->getChildren());

        $group->remove($child);
        $this->assertFalse($group->hasChildren());
    }

    #[Test]
    public function to_array_includes_visible_children(): void
    {
        $group = MenuGroup::make(label: 'Admin', icon: 'admin');
        $child = MenuItem::make(label: 'Users', icon: 'people', href: '/users');
        $group->add($child);

        $array = $group->toArray();

        $this->assertSame('Admin', $array['label']);
        $this->assertTrue($array['hasChildren']);
        $this->assertCount(1, $array['children']);
        $this->assertSame('Users', $array['children'][0]['label']);
    }

    #[Test]
    public function can_view_requires_at_least_one_visible_child(): void
    {
        $group = MenuGroup::make(label: 'Admin', icon: 'admin');
        $protectedChild = MenuItem::make(label: 'Secret', icon: 'lock', href: '/secret', role: 'admin');
        $group->add($protectedChild);

        $this->assertFalse($group->canView(null));
    }

    #[Test]
    public function can_view_returns_true_when_group_has_no_children(): void
    {
        $group = MenuGroup::make(label: 'Empty', icon: 'folder');

        $this->assertTrue($group->canView(null));
    }
}
