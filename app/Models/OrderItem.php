<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    //
    protected $fillable = ['order_id','phone_id','quantity','price'];

    public function phone()
    {
        return $this->belongsTo(Phone::class);
    }
}
