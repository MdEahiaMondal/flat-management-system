<?php

namespace App\Policies;

use App\Models\BillCategory;
use App\Models\User;

class BillCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'house_owner']);
    }

    public function view(User $user, BillCategory $billCategory): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('house_owner') &&
            $billCategory->tenant_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('house_owner');
    }

    public function update(User $user, BillCategory $billCategory): bool
    {
        return $user->hasRole('house_owner') &&
            $billCategory->tenant_id === $user->id;
    }

    public function delete(User $user, BillCategory $billCategory): bool
    {
        return $user->hasRole('house_owner') &&
            $billCategory->tenant_id === $user->id;
    }
}
