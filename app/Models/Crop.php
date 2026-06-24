<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    protected $fillable = ['name','variety','yield_dt','seeding_rate','veg_days'];
}
