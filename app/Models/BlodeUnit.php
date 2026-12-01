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
public function donation(){
    return $this->belongsTo(Donation::class);
}
public function patients(){
    return $this->belongsToMany(Patient::class,'transfusion','blode_unit_id','patient_id')
    ->withPivot('transfusion_date','notes')
    ->withTimestamps();
}


}
