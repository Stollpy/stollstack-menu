<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu\Components;

use SplObjectStorage;
use StollStack\Feature\Menu\Dto\MenuItemDto;

class MenuGroup extends MenuComponent
{
    /** @var SplObjectStorage<MenuComponent, null> */
    protected SplObjectStorage $children;

    public function __construct()
    {
        $this->children = new SplObjectStorage;
    }

    public static function make(
        string $label,
        string $icon,
        ?string $href = null,
        ?string $permission = null,
        ?string $role = null,
    ): self {
        $group = new self;
        $group->data = new MenuItemDto(
            label: $label,
            icon: $icon,
            href: $href ?? '',
            permission: $permission,
            role: $role,
        );

        return $group;
    }

    public function isComposite(): bool
    {
        return true;
    }

    public function add(MenuComponent $component): void
    {
        $this->children->attach($component);
        $component->setParent($this);
    }

    public function remove(MenuComponent $component): void
    {
        $this->children->detach($component);
        $component->setParent(null);
    }

    /** @param MenuComponent[] $components */
    public function addMany(array $components): void
    {
        foreach ($components as $component) {
            $this->add($component);
        }
    }

    public function hasChildren(): bool
    {
        return $this->children->count() > 0;
    }

    /** @return MenuComponent[] */
    public function getChildren(): array
    {
        $children = [];
        foreach ($this->children as $child) {
            $children[] = $child;
        }

        return $children;
    }

    public function canView(?object $user = null): bool
    {
        if (! $this->data->canView($user)) {
            return false;
        }

        foreach ($this->children as $child) {
            if ($child->canView($user)) {
                return true;
            }
        }

        return ! $this->hasChildren();
    }

    public function toArray(?object $user = null): array
    {
        $children = [];
        $isActive = false;

        foreach ($this->children as $child) {
            $childArray = $child->toVisibleArray($user);
            if ($childArray !== null) {
                $children[] = $childArray;
                if (! empty($childArray['isActive'])) {
                    $isActive = true;
                }
            }
        }

        return [
            'label' => $this->data->label,
            'icon' => $this->data->icon,
            'href' => $this->data->href,
            'isActive' => $isActive,
            'badge' => $this->data->badge,
            'badgeVariant' => $this->data->badgeVariant,
            'hasChildren' => count($children) > 0,
            'children' => $children,
        ];
    }
}
