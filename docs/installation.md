# Installation

## Install the Package

```bash
composer require stollstack/menu
```

The service provider is auto-discovered. This package also installs `stollstack/feature` as a dependency.

## Publish Configuration

```bash
php artisan vendor:publish --tag=stollstack-menu-config
```

This publishes `config/stollstack-menu.php`.

## How It Integrates

Once installed, the menu package binds `MenuRegistrar` to the container. StollStack features that define `menuItems()` will automatically push their items into the menu registry during activation — no manual wiring needed.
