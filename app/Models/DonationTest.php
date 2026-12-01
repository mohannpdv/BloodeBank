<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationTest extends Model
{  protected $fillable = [
       'donation_id',
        'test_type',
        'result'
        ];
public function donation(){
    return $this->belongsTo(Donation::class);
}
}
