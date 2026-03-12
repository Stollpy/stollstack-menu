<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu\Components;

use StollStack\Feature\Menu\Dto\MenuItemDto;

class MenuItem extends MenuComponent
{
    public static function make(
        string $label,
        string $icon,
        string $href,
        ?string $permission = null,
        ?string $role = null,
        ?string $badge = null,
        ?string $badgeVariant = null,
    ): self {
        $item = new self;
        $item->data = new MenuItemDto(
            label: $label,
            icon: $icon,
            href: $href,
            permission: $permission,
            role: $role,
            badge: $badge,
            badgeVariant: $badgeVariant,
        );

        return $item;
    }

    public function toArray(?object $user = null): array
    {
        return [
            'label' => $this->data->label,
            'icon' => $this->data->icon,
            'href' => $this->data->href,
            'isActive' => $this->isActive(),
            'badge' => $this->data->badge,
            'badgeVariant' => $this->data->badgeVariant,
            'hasChildren' => false,
            'children' => [],
        ];
    }

    protected function isActive(): bool
    {
        if ($this->data->href === '') {
            return false;
        }

        $currentPath = '/'.ltrim(request()->path(), '/');
        $href = '/'.ltrim($this->data->href, '/');

        return $currentPath === $href;
    }
}
