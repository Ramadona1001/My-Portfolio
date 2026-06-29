<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;

class ProjectPolicy
{
    use ChecksPermissions;

    public function viewAny(User $user): bool
    {
        return $this->canManageContent($user);
    }

    public function view(User $user, Project $project): bool
    {
        return $this->canManageContent($user);
    }

    public function create(User $user): bool
    {
        return $this->canManageContent($user);
    }

    public function update(User $user, Project $project): bool
    {
        return $this->canManageContent($user);
    }

    public function delete(User $user, Project $project): bool
    {
        return $this->canManageContent($user);
    }

    public function restore(User $user, Project $project): bool
    {
        return $this->canManageContent($user);
    }

    public function forceDelete(User $user, Project $project): bool
    {
        return $this->canManageContent($user);
    }
}
