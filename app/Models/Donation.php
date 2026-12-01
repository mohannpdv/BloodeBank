<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{  protected $fillable = [
       'donor_id',
        'donation_date',
        'notes'

    ];
public function donationTests(){
    return $this->hasMany(DonationTest::class);
}
public function donor(){
    return $this->belongsTo(Donor::class);
}
public function blodeUnits(){
    return $this->hasMany(BlodeUnit::class);
}
}