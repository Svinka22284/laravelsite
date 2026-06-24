<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Machinery extends Model
{
    protected $fillable = ['type','brand','fuel_norm'];

    public function operations()
    {
        return $this->hasMany(Operation::class);
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }
}
