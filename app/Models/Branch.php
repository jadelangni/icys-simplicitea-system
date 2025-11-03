<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'name',
        'code',
        'address',
        'phone',
        'email',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the users for the branch.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the sales for the branch.
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Get the inventory logs for the branch.
     */
    public function inventoryLogs()
    {
        return $this->hasMany(InventoryLog::class);
    }
}
