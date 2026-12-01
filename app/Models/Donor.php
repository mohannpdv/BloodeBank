<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'birth_date',
        'blode_type_id',
        'last_donation_date'
    ];
public function donations(){
    return $this->hasMany(Donation::class);
}
public function blodeType(){
    return $this->belongsTo(BlodeType::class);
}
}
