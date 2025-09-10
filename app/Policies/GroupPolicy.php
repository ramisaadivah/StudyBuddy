<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class GroupPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any groups.
     */
    public function viewAny(User $user)
    {
        return true; // Any authenticated user can view their groups list
    }

    /**
     * Determine whether the user can view the group.
     */
    public function view(User $user, Group $group)
    {
        // User can view if they belong to the group
        return $group->members->contains($user);
    }

    /**
     * Determine whether the user can create groups.
     */
    public function create(User $user)
    {
        // Allow all authenticated users to create groups
        return true;
    }

    /**
     * Determine whether the user can update the group.
     */
    public function update(User $user, Group $group)
    {
        // Only group creator can update group details or members
        return $group->created_by == $user->id;
    }

    /**
     * Determine whether the user can delete the group.
     */
    public function delete(User $user, Group $group)
    {
        // Only group creator can delete
        return $group->created_by == $user->id;
    }

    /**
     * Determine whether the user can restore the group.
     */
    public function restore(User $user, Group $group)
    {
        // Not implemented, deny by default
        return false;
    }

    /**
     * Determine whether the user can permanently delete the group.
     */
    public function forceDelete(User $user, Group $group)
    {
        // Not implemented, deny by default
        return false;
    }
}

