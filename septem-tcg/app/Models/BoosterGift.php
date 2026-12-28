<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BoosterGift extends Model
{
    protected $fillable = ['from_user_id', 'to_user_id', 'quantity'];

    public function from()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function to()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
