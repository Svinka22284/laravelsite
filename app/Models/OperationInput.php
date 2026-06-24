<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperationInput extends Model
{
     protected $fillable = ['field_id','date_start','date_end','duration','worker','material','rate','price'];

    public function operation()
    {
        return $this->belongsTo(Operation::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }
}
