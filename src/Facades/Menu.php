<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu\Facades;

use Illuminate\Support\Facades\Facade;
use StollStack\Feature\Menu\MenuBuilder;
use StollStack\Feature\Menu\MenuDirector;

/**
 * @method static MenuBuilder create(string $name)
 * @method static MenuDirector register(string $name, MenuBuilder $builder)
 * @method static MenuBuilder|null get(string $name)
 * @method static bool has(string $name)
 * @method static array build(string $name, ?object $user = null)
 * @method static string[] getMenuNames()
 * @method static array mainMenu(?object $user = null)
 * @method static array systemMenu(?object $user = null)
 * @method static array all(?object $user = null)
 *
 * @see MenuDirector
 */
class Menu extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return MenuDirector::class;
    }
}
