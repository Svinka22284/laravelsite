<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = ['machine_id','date','cost'];

    public function machinery()
    {
        return $this->belongsTo(Machinery::class);
    }
}
