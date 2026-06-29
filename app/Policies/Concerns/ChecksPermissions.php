<?php

namespace App\Policies\Concerns;

use App\Models\User;

trait ChecksPermissions
{
    protected function canAccessPanel(User $user): bool
    {
        return $user->can('view admin panel');
    }

    protected function canManageContent(User $user): bool
    {
        return $this->canAccessPanel($user) && $user->can('manage content');
    }

    protected function canManageSettings(User $user): bool
    {
        return $this->canAccessPanel($user) && $user->can('manage settings');
    }

    protected function canManageSeo(User $user): bool
    {
        return $this->canAccessPanel($user) && $user->can('manage seo');
    }

    protected function canManageMessages(User $user): bool
    {
        return $this->canAccessPanel($user) && $user->can('manage messages');
    }

    protected function canManageUsers(User $user): bool
    {
        return $this->canAccessPanel($user) && $user->can('manage users');
    }
}
