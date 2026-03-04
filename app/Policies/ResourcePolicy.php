<?php

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Auth\Access\HandlesAuthorization;

abstract class ResourcePolicy
{
    use HandlesAuthorization;

    protected string $modelName;

    protected function check(AuthUser $user, string $action): bool
    {
        return $user->can($action . ':' . $this->modelName);
    }

    public function viewAny(AuthUser $user): bool
    {
        return $this->check($user, 'ViewAny');
    }

    public function view(AuthUser $user): bool
    {
        return $this->check($user, 'View');
    }

    public function create(AuthUser $user): bool
    {
        return $this->check($user, 'Create');
    }

    public function update(AuthUser $user): bool
    {
        return $this->check($user, 'Update');
    }

    public function delete(AuthUser $user): bool
    {
        return $this->check($user, 'Delete');
    }

    public function restore(AuthUser $user): bool
    {
        return $this->check($user, 'Restore');
    }

    public function forceDelete(AuthUser $user): bool
    {
        return $this->check($user, 'ForceDelete');
    }

    public function forceDeleteAny(AuthUser $user): bool
    {
        return $this->check($user, 'ForceDeleteAny');
    }

    public function restoreAny(AuthUser $user): bool
    {
        return $this->check($user, 'RestoreAny');
    }

    public function replicate(AuthUser $user): bool
    {
        return $this->check($user, 'Replicate');
    }

    public function reorder(AuthUser $user): bool
    {
        return $this->check($user, 'Reorder');
    }
}