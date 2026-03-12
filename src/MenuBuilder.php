<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu;

use StollStack\Feature\Menu\Components\MenuComponent;
use StollStack\Feature\Menu\Components\MenuItem;
use StollStack\Feature\Menu\Components\MenuGroup;

class MenuBuilder
{
    protected string $name;

    /** @var MenuComponent[] */
    protected array $items = [];

    public static function make(string $name): self
    {
        $builder = new self;
        $builder->name = $name;

        return $builder;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /** @return MenuComponent[] */
    public function getItems(): array
    {
        return $this->items;
    }

    public function addItem(MenuComponent $item): self
    {
        $this->items[] = $item;

        return $this;
    }

    /** @param MenuComponent[] $items */
    public function addItems(array $items): self
    {
        foreach ($items as $item) {
            $this->items[] = $item;
        }

        return $this;
    }

    public function withDashboard(): self
    {
        return $this->addItem(
            MenuItem::make(label: 'Dashboard', icon: 'grid_view', href: '/')
        );
    }

    public function withProfileSettings(): self
    {
        return $this->addItem(
            MenuItem::make(label: 'Profile Settings', icon: 'manage_accounts', href: '/user/profile')
        );
    }

    public function withGroup(
        string $label,
        string $icon,
        array $children,
        ?string $permission = null,
        ?string $role = null,
    ): self {
        $group = MenuGroup::make(
            label: $label,
            icon: $icon,
            permission: $permission,
            role: $role,
        );
        $group->addMany($children);

        return $this->addItem($group);
    }

    /** @return array<int, array<string, mixed>> */
    public function build(?object $user = null): array
    {
        $result = [];

        foreach ($this->items as $item) {
            $array = $item->toVisibleArray($user);
            if ($array !== null) {
                $result[] = $array;
            }
        }

        return $result;
    }

    /** @return array<int, array<string, mixed>> */
    public function buildAll(): array
    {
        return array_map(
            fn (MenuComponent $item) => $item->toArray(),
            $this->items
        );
    }
}
