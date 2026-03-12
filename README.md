# StollStack Menu

Extensible, role-aware menu system for Laravel. Builds menus declaratively or automatically from activated StollStack features.

## Requirements

- PHP 8.2+
- Laravel 11+ or 12+
- `stollstack/feature` ^1.0

## Installation

```bash
composer require stollstack/menu
```

## Quick Start

```php
use StollStack\Feature\Menu\Facades\Menu;
use StollStack\Feature\Menu\Components\MenuItem;

$builder = Menu::create('main');
$builder->withDashboard();
$builder->addItem(MenuItem::make(label: 'Users', icon: 'people', href: '/users'));

$items = Menu::build('main', auth()->user());
```

## Documentation

- [Installation](docs/installation.md)
- [Configuration](docs/configuration.md)
- [Usage](docs/usage.md)
- [API Reference](docs/api.md)

## License

MIT
