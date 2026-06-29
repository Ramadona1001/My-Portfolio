<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;
use Illuminate\Database\Eloquent\Model;

class SettingsPolicy
{
    use ChecksPermissions;

    public function viewAny(User $user): bool
    {
        return $this->canManageSettings($user);
    }

    public function view(User $user, Model $model): bool
    {
        return $this->canManageSettings($user);
    }

    public function create(User $user): bool
    {
        return $this->canManageSettings($user);
    }

    public function update(User $user, Model $model): bool
    {
        return $this->canManageSettings($user);
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->canManageSettings($user);
    }
}
