<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FieldBoundary extends Model
{
    protected $fillable = ['field_id','geojson','last_update'];

    public function field()
    {
        return $this->belongsTo(Field::class);
    }
}
   