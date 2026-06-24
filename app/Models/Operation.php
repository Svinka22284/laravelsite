<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    protected $fillable = [
        'field_id','date_start','date_end','duration',
        'worker','material','rate','price'
    ];
    public function field()
    {
        return $this->belongsTo(Field::class);
    }

    public function machinery()
    {
        return $this->belongsTo(Machinery::class);
    }

    public function inputs()
    {
        return $this->hasMany(OperationInput::class);
    }

    public function inventoryTransactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }
}