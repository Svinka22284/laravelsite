<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryTransaction extends Model
{
    protected $fillable = [
        'inv_id','type','amount'
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function operation()
    {
        return $this->belongsTo(Operation::class);
    }
}
