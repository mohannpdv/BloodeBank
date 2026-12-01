<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{protected $fillable = [
        'name',
        'email',
        'phone',
    ];
public function blodeUnits(){
    return $this->belongsToMany(BlodeUnit::class,'transfusion','patient_id','blode_unit_id')
    ->withPivot('transfusion_date','notes')
    ->withTimestamps();
}
}
