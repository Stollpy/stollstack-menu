# API Reference

## MenuDirector

`StollStack\Feature\Menu\MenuDirector`

Accessed via the `Menu` facade.

| Method | Return | Description |
|---|---|---|
| `create(string $name)` | `MenuBuilder` | Create and register a new menu builder. |
| `register(string $name, MenuBuilder $builder)` | `self` | Register an existing builder. |
| `get(string $name)` | `?MenuBuilder` | Get a registered builder by name. |
| `has(string $name)` | `bool` | Check if a menu exists. |
| `build(string $name, ?object $user = null)` | `array` | Build a menu, merging registry items if needed. |
| `getMenuNames()` | `string[]` | All registered menu names. |
| `mainMenu(?object $user = null)` | `array` | Shortcut for `build('main')`. |
| `systemMenu(?object $user = null)` | `array` | Shortcut for `build('system')`. |
| `all(?object $user = null)` | `array` | Returns `['main' => [...], 'system' => [...]]`. |

---

## MenuBuilder

`StollStack\Feature\Menu\MenuBuilder`

| Method | Return | Description |
|---|---|---|
| `static make(string $name)` | `self` | Create a new builder instance. |
| `getName()` | `string` | Get the menu name. |
| `getItems()` | `MenuComponent[]` | Get raw items. |
| `addItem(MenuComponent $item)` | `self` | Append a single item. |
| `addItems(array $items)` | `self` | Append multiple items. |
| `withDashboard()` | `self` | Add a default Dashboard item. |
| `withProfileSettings()` | `self` | Add a default Profile Settings item. |
| `withGroup(string $label, string $icon, array $children, ?string $permission, ?string $role)` | `self` | Add a group with children. |
| `build(?object $user = null)` | `array` | Build visible items for user. |
| `buildAll()` | `array` | Build all items ignoring visibility. |

---

## MenuRegistry

`StollStack\Feature\Menu\MenuRegistry`

Implements `MenuRegistrar`. Used internally by features to push menu items.

| Method | Return | Description |
|---|---|---|
| `register(string $menu, mixed ...$items)` | `void` | Register items under a section. |
| `getItems(string $menu)` | `array` | Get items for a section. |
| `all()` | `array` | All items grouped by section. |

---

## MenuComponent (abstract)

`StollStack\Feature\Menu\Components\MenuComponent`

| Method | Return | Description |
|---|---|---|
| `getData()` | `MenuItemDto` | Get the underlying DTO. |
| `setParent(?MenuComponent $parent)` | `void` | Set parent component. |
| `getParent()` | `?MenuComponent` | Get parent component. |
| `canView(?object $user)` | `bool` | Whether the user can see this item. |
| `isComposite()` | `bool` | Whether this component has children. |
| `hasChildren()` | `bool` | Whether it currently has children. |
| `getChildren()` | `MenuComponent[]` | Get child components. |
| `toArray(?object $user = null)` | `array` | **(abstract)** Convert to array. |
| `toVisibleArray(?object $user = null)` | `?array` | Convert to array if visible, `null` otherwise. |

---

## MenuItem

`StollStack\Feature\Menu\Components\MenuItem`

| Parameter | Type | Default | Description |
|---|---|---|---|
| `label` | `string` | — | Display label. |
| `icon` | `string` | — | Icon identifier. |
| `href` | `string` | — | URL path. |
| `permission` | `?string` | `null` | Required permission. |
| `role` | `?string` | `null` | Required role(s), comma-separated. |
| `badge` | `?string` | `null` | Badge text. |
| `badgeVariant` | `?string` | `null` | Badge variant (e.g. `danger`). |

---

## MenuGroup

`StollStack\Feature\Menu\Components\MenuGroup`

| Parameter | Type | Default | Description |
|---|---|---|---|
| `label` | `string` | — | Group label. |
| `icon` | `string` | — | Icon identifier. |
| `href` | `?string` | `null` | Optional URL path. |
| `permission` | `?string` | `null` | Required permission. |
| `role` | `?string` | `null` | Required role(s), comma-separated. |

Additional methods:

| Method | Description |
|---|---|
| `add(MenuComponent $component)` | Add a child. |
| `remove(MenuComponent $component)` | Remove a child. |
| `addMany(array $components)` | Add multiple children. |

A group is hidden when the user cannot view it **or** when it has children but none are visible.

---

## MenuItemDto

`StollStack\Feature\Menu\Dto\MenuItemDto`

| Property | Type | Description |
|---|---|---|
| `label` | `string` | Display label. |
| `icon` | `string` | Icon identifier. |
| `href` | `string` | URL path. |
| `permission` | `?string` | Required permission. |
| `role` | `?string` | Required role(s). |
| `isActive` | `bool` | Whether the item matches the current URL. |
| `badge` | `?string` | Badge text. |
| `badgeVariant` | `?string` | Badge variant. |

| Method | Description |
|---|---|
| `requiresAuthorization(): bool` | Whether role or permission is set. |
| `canView(?object $user): bool` | Whether the user passes role/permission checks. |
