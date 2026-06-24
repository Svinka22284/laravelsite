<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = ['cat','name','qty','unit','price'];

    public function transactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }
}
 