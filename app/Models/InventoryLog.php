<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLog extends Model
{
    protected $fillable = [
        'product_id',
        'branch_id',
        'user_id',
        'type',
        'quantity_changed',
        'quantity_after',
        'notes',
    ];

    protected $casts = [
        'quantity_changed' => 'integer',
        'quantity_after' => 'integer',
    ];

    /**
     * Get the product that owns the inventory log.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the branch that owns the inventory log.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the user that created the inventory log.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
