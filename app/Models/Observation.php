<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Observation extends Model
{
   protected $fillable = [
        'field_id','crop','date','growth_stage','weeds',
        'pests','diseases','notes','photo'
    ];

    public function field()
    {
        return $this->belongsTo(Field::class);
    }
}
