# Usage

## Building Menus Manually

### Create a Menu

```php
use StollStack\Feature\Menu\Facades\Menu;

$builder = Menu::create('sidebar');
```

### Add Items

```php
use StollStack\Feature\Menu\Components\MenuItem;

$builder->addItem(
    MenuItem::make(
        label: 'Dashboard',
        icon: 'grid_view',
        href: '/',
    )
);
```

### Convenience Methods

```php
$builder->withDashboard();         // Adds Dashboard -> /
$builder->withProfileSettings();   // Adds Profile Settings -> /user/profile
```

### Add a Group with Children

```php
use StollStack\Feature\Menu\Components\MenuItem;

$builder->withGroup(
    label: 'Settings',
    icon: 'settings',
    children: [
        MenuItem::make(label: 'General', icon: 'tune', href: '/settings/general'),
        MenuItem::make(label: 'Billing', icon: 'credit_card', href: '/settings/billing'),
    ],
    role: 'administrator',
);
```

### Build the Menu

```php
$items = $builder->build(auth()->user());
```

Returns an array of items filtered by the user's roles/permissions. Each item has this shape:

```php
[
    'label' => 'Dashboard',
    'icon' => 'grid_view',
    'href' => '/',
    'isActive' => true,
    'badge' => null,
    'badgeVariant' => null,
    'hasChildren' => false,
    'children' => [],
]
```

## Role & Permission Gating

Menu items and groups accept `role` and `permission` parameters:

```php
MenuItem::make(
    label: 'Admin Panel',
    icon: 'admin_panel_settings',
    href: '/admin',
    role: 'administrator',           // Comma-separated for multiple roles
    permission: 'manage-settings',
);
```

- If neither `role` nor `permission` is set, the item is visible to everyone.
- Roles and permissions are checked via the `RoleChecker` contract from `stollstack/feature`.
- For groups, the group is hidden if no children are visible to the user.

## Auto-Registration from Features

When a StollStack feature defines `menuItems()`, those items are automatically registered into the `MenuRegistry` during feature activation:

```php
class TeamsFeature extends Feature
{
    public function menuItems(string $menu): array
    {
        if ($menu !== 'system') {
            return [];
        }

        return [
            MenuItem::make(label: 'Members', icon: 'group', href: '/members'),
        ];
    }
}
```

No additional setup required — the `MenuDirector` merges registry items when building.

## Using the MenuDirector via Facade

```php
use StollStack\Feature\Menu\Facades\Menu;

// Build a specific menu
$items = Menu::build('main', $user);

// Shortcuts for built-in sections
$mainItems = Menu::mainMenu($user);
$systemItems = Menu::systemMenu($user);

// Get all menus at once
$all = Menu::all($user);
// Returns: ['main' => [...], 'system' => [...]]
```

## Passing Menus to Inertia

A typical setup in `HandleInertiaRequests`:

```php
use StollStack\Feature\Menu\Facades\Menu;

public function share(Request $request): array
{
    return array_merge(parent::share($request), [
        'menus' => fn () => Menu::all($request->user()),
    ]);
}
```

## Creating Custom Components

Extend `MenuComponent` for custom item types:

```php
use StollStack\Feature\Menu\Components\MenuComponent;
use StollStack\Feature\Menu\Dto\MenuItemDto;

class MenuDivider extends MenuComponent
{
    public static function make(): self
    {
        $divider = new self;
        $divider->data = new MenuItemDto(label: '', icon: '', href: '');
        return $divider;
    }

    public function toArray(?object $user = null): array
    {
        return ['type' => 'divider'];
    }
}
```

## Badges

Items support badges for notifications or status indicators:

```php
MenuItem::make(
    label: 'Inbox',
    icon: 'mail',
    href: '/inbox',
    badge: '3',
    badgeVariant: 'danger',
);
```
