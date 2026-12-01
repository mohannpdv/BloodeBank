<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlodeType extends Model
{
     protected $fillable = [
        'name',
        'description'
    ];
public function blodeUnits(){
    return $this->hasMany(BlodeUnit::class);
}
}
