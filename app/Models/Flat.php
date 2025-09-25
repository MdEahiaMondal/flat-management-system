<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flat extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'flat_number',
        'flat_owner_name',
        'flat_owner_phone',
        'flat_owner_email',
        'building_id',
        'tenant_id',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }

    public function tenant()
    {
        return $this->hasOne(Tenant::class);
    }

    public function scopeWithUnpaidBills($query)
    {
        return $query->whereHas('bills', function ($q) {
            $q->where('status', 'unpaid');
        });
    }
}
