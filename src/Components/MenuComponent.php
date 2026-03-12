<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu\Components;

use LogicException;
use StollStack\Feature\Menu\Dto\MenuItemDto;

abstract class MenuComponent
{
    protected ?MenuComponent $parent = null;

    protected MenuItemDto $data;

    public function setParent(?MenuComponent $parent): void
    {
        $this->parent = $parent;
    }

    public function getParent(): ?MenuComponent
    {
        return $this->parent;
    }

    public function getData(): MenuItemDto
    {
        return $this->data;
    }

    public function add(MenuComponent $component): void
    {
        throw new LogicException('Cannot add children to a leaf component.');
    }

    public function remove(MenuComponent $component): void
    {
        throw new LogicException('Cannot remove children from a leaf component.');
    }

    public function isComposite(): bool
    {
        return false;
    }

    public function hasChildren(): bool
    {
        return false;
    }

    /** @return MenuComponent[] */
    public function getChildren(): array
    {
        return [];
    }

    public function canView(?object $user): bool
    {
        return $this->data->canView($user);
    }

    /** @return array<string, mixed> */
    abstract public function toArray(?object $user = null): array;

    /** @return array<string, mixed>|null */
    public function toVisibleArray(?object $user = null): ?array
    {
        if (! $this->canView($user)) {
            return null;
        }

        return $this->toArray($user);
    }
}
