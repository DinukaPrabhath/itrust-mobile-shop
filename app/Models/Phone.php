<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Phone extends Model
{
    protected $fillable = [
        'name', 'storage', 'color', 'price', 'description', 'image',
    ];
    public function carts()
{
    return $this->hasMany(Cart::class);
}

}