<?php

namespace App\Policies;

use App\Models\ContactMessage;
use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;

class ContactMessagePolicy
{
    use ChecksPermissions;

    public function viewAny(User $user): bool
    {
        return $this->canManageMessages($user);
    }

    public function view(User $user, ContactMessage $contactMessage): bool
    {
        return $this->canManageMessages($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, ContactMessage $contactMessage): bool
    {
        return $this->canManageMessages($user);
    }

    public function delete(User $user, ContactMessage $contactMessage): bool
    {
        return $this->canManageMessages($user);
    }

    public function restore(User $user, ContactMessage $contactMessage): bool
    {
        return $this->canManageMessages($user);
    }

    public function forceDelete(User $user, ContactMessage $contactMessage): bool
    {
        return $this->canManageMessages($user);
    }
}
