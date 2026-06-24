<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Harvest extends Model
{
    protected $fillable = ['field_id','weight','moisture'];

    public function fieldCrop()
    {
        return $this->belongsTo(FieldCrop::class);
    }
}
