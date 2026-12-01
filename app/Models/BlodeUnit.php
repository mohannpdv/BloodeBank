<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlodeUnit extends Model
{
     protected $fillable = [
        'name',
        'donation_id',
        'blode_type_id',
        'quantity_ml',
        'status',
        'expiry_date'

    ];
public function blodeType(){
    return $this->belongsTo(BlodeType::class);
}
public function donations(){
    return $this->belongsTo(Donation::class);
}
public function transfusion(){
    return $this->belongsToMany(Patient::class,'transfusion');
}

}
