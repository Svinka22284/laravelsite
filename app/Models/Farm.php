<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farm extends Model
{
  protected $table = 'farms';

    protected $fillable = ['name','region','area'];

    public function fields()
    {
        return $this->hasMany(Field::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

}
