<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;
use Illuminate\Database\Eloquent\Model;

class ContentPolicy
{
    use ChecksPermissions;

    public function viewAny(User $user): bool
    {
        return $this->canManageContent($user);
    }

    public function view(User $user, Model $model): bool
    {
        return $this->canManageContent($user);
    }

    public function create(User $user): bool
    {
        return $this->canManageContent($user);
    }

    public function update(User $user, Model $model): bool
    {
        return $this->canManageContent($user);
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->canManageContent($user);
    }

    public function restore(User $user, Model $model): bool
    {
        return $this->canManageContent($user);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return $this->canManageContent($user);
    }
}
