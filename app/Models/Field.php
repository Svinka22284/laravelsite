<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = ['name','area','soil','land_use','ownership','rent'];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function crops()
    {
        return $this->hasMany(FieldCrop::class);
    }

    public function boundaries()
    {
        return $this->hasOne(FieldBoundary::class);
    }
}
