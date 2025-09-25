<?php

namespace App\Policies;

use App\Models\Building;
use App\Models\User;

class BuildingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'house_owner']);
    }

    public function view(User $user, Building $building): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('house_owner') &&
            $building->house_owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('house_owner');
    }

    public function update(User $user, Building $building): bool
    {
        return $user->hasRole('house_owner') &&
            $building->house_owner_id === $user->id;
    }

    public function delete(User $user, Building $building): bool
    {
        return $user->hasRole('house_owner') &&
            $building->house_owner_id === $user->id;
    }
}
