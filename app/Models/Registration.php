<?php

namespace App\Models;

use App\Models\User;
use App\Models\Event;
use App\Models\Coupon;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $guarded = [];

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
    
}
