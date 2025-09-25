<?php
//
namespace App\Traits;
//
//use App\Models\User;
//use Illuminate\Database\Eloquent\Builder;
//
//trait BelongsToTenant
//{
//    protected static function bootBelongsToTenant()
//    {
//        static::addGlobalScope('tenant', function (Builder $builder) {
//            if (auth()->check()) {
//                $user = auth()->user();
//                if ($user->hasRole('house_owner')) {
//                    $builder->where('tenant_id', $user->id);
//                } elseif ($user->hasRole('tenant')) {
//                    $builder->whereHas('building', function ($query) use ($user) {
//                        $query->where('house_owner_id', $user->assigned_to);
//                    });
//                }
//            }
//        });
//        static::creating(function ($model) {
//            if (auth()->check() && auth()->user()->hasRole('house_owner')) {
//                $model->tenant_id = auth()->id();
//            }
//        });
//    }
//}
trait BelongsToTenant
{
    protected static function bootBelongsToTenant()
    {
        static::addGlobalScope('tenant', function ($builder) {
            if (!auth()->check()) return;
            $user = auth()->user();
            if ($user->hasRole('house_owner')) {
                $builder->where('tenant_id', $user->id);
            } elseif ($user->hasRole('tenant')) {
                if (method_exists($builder->getModel(), 'building')) {
                    $builder->whereHas('building', function ($q) use ($user) {
                        $q->where('house_owner_id', $user->assigned_to);
                    });
                }
            }
        });
        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->hasRole('house_owner')) {
                $model->tenant_id = auth()->id();
            }
        });
    }
}
