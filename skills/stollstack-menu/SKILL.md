---
name: stollstack-menu
description: Explains the StollStack Menu package structure, MenuDirector, MenuBuilder, MenuItem, MenuGroup, and MenuRegistry. Use when modifying menu behavior, adding menu items, customizing the menu system, or editing files in stollstack/menu.
---

# StollStack Menu

## Package location
`etc/lib/stollstack/menu/` — Namespace: `StollStack\Feature\Menu\`

## Key classes

| Class | Role |
|-------|------|
| `MenuRegistry` | Implements `MenuRegistrar`. Features push items here during activation |
| `MenuDirector` | Orchestrator. Lazy-builds menus from registry. `mainMenu()`, `systemMenu()`, `all()` |
| `MenuBuilder` | Fluent builder. `addItem()`, `withDashboard()`, `withProfileSettings()`, `withGroup()` |
| `Components\MenuItem` | Leaf. `MenuItem::make(label, icon, href, ?permission, ?role, ?badge)` |
| `Components\MenuGroup` | Composite. `MenuGroup::make(label, icon)`, then `add()` children |
| `Components\MenuComponent` | Abstract base (Composite pattern) |
| `Dto\MenuItemDto` | Data class. `canView($user)` uses `RoleChecker` contract |
| `Facades\Menu` | Facade for `MenuDirector` |

## How menu auto-registration works

1. Feature calls `activate()` → core's `pushMenuItems()` runs
2. `pushMenuItems()` checks `app()->bound(MenuRegistrar::class)` — skip if menu not installed
3. Calls feature's `menuItems('main')` and `menuItems('system')`
4. Pushes returned items to `MenuRegistry`
5. `MenuDirector` lazy-builds from registry on first `mainMenu()`/`systemMenu()` call

## Adding a menu item from a feature

```php
public function menuItems(string $menu): array
{
    if ($menu !== 'system') return [];
    if (!class_exists(MenuItem::class)) return [];

    return [
        MenuItem::make(label: 'My Feature', icon: 'star', href: '/my-feature', role: 'administrator'),
    ];
}
```

## Manual menu override (app-level)

```php
// In a ServiceProvider or middleware
$director = app(MenuDirector::class);
$director->register('main', MenuBuilder::make('main')->withDashboard()->addItem(
    MenuItem::make(label: 'Custom', icon: 'custom', href: '/custom')
));
```

## Role-based visibility

`MenuItemDto::canView($user)` uses `app(RoleChecker::class)`. Comma-separated roles = OR logic:
```php
MenuItem::make(label: 'X', icon: 'x', href: '/x', role: 'administrator,developer')
```

## Modifying

- **Add convenience method to MenuBuilder**: add a `with{Feature}()` method to `MenuBuilder`
- **Custom MenuComponent**: extend `MenuComponent`, implement `toArray()`
- **Override MenuDirector**: extend, rebind in a ServiceProvider
