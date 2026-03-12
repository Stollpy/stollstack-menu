# Configuration

After publishing, the config lives at `config/stollstack-menu.php`.

## Menu Sections

```php
'sections' => [
    'main',
    'system',
],
```

Defines the available menu sections. Features register items into these sections via `menuItems($section)`.

By default, `MenuDirector::all()` builds and returns both `main` and `system` menus.
