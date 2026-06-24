<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FieldCrop extends Model
{
    protected $fillable = ['crop_name','area','yield_dt','price_dt','byproduct','byproduct_qty','byproduct_price','cert_seed_pct','zzr_intensity','total'];

    public function field()
    {
        return $this->belongsTo(Field::class);
    }

    public function crop()
    {
        return $this->belongsTo(Crop::class);
    }
}
