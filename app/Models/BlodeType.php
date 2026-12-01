<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlodeType extends Model
{
     protected $fillable = [
        'name',
        'description'
    ];

public function donors(){
    return $this->hasMany(Donor::class);
}

public function blodeUnits(){
    return $this->hasMany(BlodeUnit::class);
}
}
