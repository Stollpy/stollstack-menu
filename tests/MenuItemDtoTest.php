<?php

declare(strict_types=1);

namespace StollStack\Feature\Menu\Tests;

use Illuminate\Contracts\Auth\Authenticatable;
use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\Auth\SpatieRoleChecker;
use StollStack\Feature\Contracts\RoleChecker;
use StollStack\Feature\Menu\Dto\MenuItemDto;

class MenuItemDtoTest extends TestCase
{
    #[Test]
    public function can_view_returns_true_when_no_auth_required(): void
    {
        $dto = new MenuItemDto(label: 'Public', icon: 'home', href: '/');

        $this->assertTrue($dto->canView(null));
    }

    #[Test]
    public function can_view_returns_false_when_user_is_null_and_auth_required(): void
    {
        $dto = new MenuItemDto(label: 'Admin', icon: 'lock', href: '/admin', role: 'admin');

        $this->assertFalse($dto->canView(null));
    }

    #[Test]
    public function can_view_delegates_to_role_checker_for_role(): void
    {
        $user = $this->createMock(Authenticatable::class);

        $checker = $this->createMock(RoleChecker::class);
        $checker->method('hasRole')->willReturn(true);

        $this->app->instance(RoleChecker::class, $checker);

        $dto = new MenuItemDto(label: 'Admin', icon: 'lock', href: '/admin', role: 'admin');

        $this->assertTrue($dto->canView($user));
    }

    #[Test]
    public function can_view_delegates_to_role_checker_for_permission(): void
    {
        $user = $this->createMock(Authenticatable::class);

        $checker = $this->createMock(RoleChecker::class);
        $checker->method('hasRole')->willReturn(true);
        $checker->method('hasPermission')->willReturn(false);

        $this->app->instance(RoleChecker::class, $checker);

        $dto = new MenuItemDto(label: 'Edit', icon: 'edit', href: '/edit', role: 'admin', permission: 'edit-posts');

        $this->assertFalse($dto->canView($user));
    }

    #[Test]
    public function requires_authorization_returns_true_when_role_or_permission_set(): void
    {
        $withRole = new MenuItemDto(label: 'A', icon: 'a', href: '/', role: 'admin');
        $withPermission = new MenuItemDto(label: 'B', icon: 'b', href: '/', permission: 'edit');
        $neither = new MenuItemDto(label: 'C', icon: 'c', href: '/');

        $this->assertTrue($withRole->requiresAuthorization());
        $this->assertTrue($withPermission->requiresAuthorization());
        $this->assertFalse($neither->requiresAuthorization());
    }
}
