<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu;

use StollStack\Feature\Menu\Components\MenuComponent;

class MenuDirector
{
    /** @var array<string, MenuBuilder> */
    protected array $menus = [];

    public function __construct(
        protected MenuRegistry $registry,
    ) {}

    public function create(string $name): MenuBuilder
    {
        $builder = MenuBuilder::make($name);
        $this->menus[$name] = $builder;

        return $builder;
    }

    public function register(string $name, MenuBuilder $builder): self
    {
        $this->menus[$name] = $builder;

        return $this;
    }

    public function get(string $name): ?MenuBuilder
    {
        return $this->menus[$name] ?? null;
    }

    public function has(string $name): bool
    {
        return isset($this->menus[$name]);
    }

    /** @return array<int, array<string, mixed>> */
    public function build(string $name, ?object $user = null): array
    {
        if (! $this->has($name)) {
            $this->menus[$name] = $this->createMenuFromRegistry($name);
        }

        return $this->menus[$name]->build($user);
    }

    /** @return string[] */
    public function getMenuNames(): array
    {
        return array_keys($this->menus);
    }

    /** @return array<int, array<string, mixed>> */
    public function mainMenu(?object $user = null): array
    {
        return $this->build('main', $user);
    }

    /** @return array<int, array<string, mixed>> */
    public function systemMenu(?object $user = null): array
    {
        return $this->build('system', $user);
    }

    /** @return array<string, array<int, array<string, mixed>>> */
    public function all(?object $user = null): array
    {
        return [
            'main' => $this->mainMenu($user),
            'system' => $this->systemMenu($user),
        ];
    }

    protected function createMenuFromRegistry(string $name): MenuBuilder
    {
        $builder = MenuBuilder::make($name);
        $items = $this->registry->getItems($name);

        foreach ($items as $item) {
            if ($item instanceof MenuComponent) {
                $builder->addItem($item);
            }
        }

        return $builder;
    }
}
