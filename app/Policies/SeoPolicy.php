<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;
use Illuminate\Database\Eloquent\Model;

class SeoPolicy
{
    use ChecksPermissions;

    public function viewAny(User $user): bool
    {
        return $this->canManageSeo($user);
    }

    public function view(User $user, Model $model): bool
    {
        return $this->canManageSeo($user);
    }

    public function create(User $user): bool
    {
        return $this->canManageSeo($user);
    }

    public function update(User $user, Model $model): bool
    {
        return $this->canManageSeo($user);
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->canManageSeo($user);
    }
}
