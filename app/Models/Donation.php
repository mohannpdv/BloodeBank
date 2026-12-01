<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{  protected $fillable = [
       'donor_id',
        'donation_date',
        'notes'

    ];
public function donationTest(){
    return $this->hasMany(DonationTest::class);
}
public function donor(){
    return $this->belongsTo(Donor::class);
}
}