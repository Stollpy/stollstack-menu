<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu\Dto;

use Illuminate\Contracts\Auth\Authenticatable;
use StollStack\Feature\Contracts\RoleChecker;
use StollStack\Feature\Dto\AbstractDto;

class MenuItemDto extends AbstractDto
{
    public function __construct(
        public string $label,
        public string $icon,
        public string $href = '',
        public ?string $permission = null,
        public ?string $role = null,
        public bool $isActive = false,
        public ?string $badge = null,
        public ?string $badgeVariant = null,
    ) {}

    public function requiresAuthorization(): bool
    {
        return $this->role !== null || $this->permission !== null;
    }

    public function canView(?object $user): bool
    {
        if (! $this->requiresAuthorization()) {
            return true;
        }

        if ($user === null || ! $user instanceof Authenticatable) {
            return false;
        }

        $checker = app(RoleChecker::class);

        if ($this->role !== null) {
            $roles = array_map('trim', explode(',', $this->role));

            if (! $checker->hasRole($user, $roles)) {
                return false;
            }
        }

        if ($this->permission !== null && ! $checker->hasPermission($user, $this->permission)) {
            return false;
        }

        return true;
    }
}
