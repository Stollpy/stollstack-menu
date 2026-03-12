<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu;

use StollStack\Feature\Contracts\MenuRegistrar;

class MenuRegistry implements MenuRegistrar
{
    /** @var array<string, array<mixed>> */
    protected array $items = [];

    public function register(string $menu, mixed ...$items): void
    {
        if (! isset($this->items[$menu])) {
            $this->items[$menu] = [];
        }

        foreach ($items as $item) {
            $this->items[$menu][] = $item;
        }
    }

    public function getItems(string $menu): array
    {
        return $this->items[$menu] ?? [];
    }

    public function all(): array
    {
        return $this->items;
    }
}
