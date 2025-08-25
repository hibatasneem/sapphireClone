<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory;
    protected $table='carts';
    protected $fillable=['user_id','session_id'];
    public function user(){
        $this->belongsTo(User::class);
    }

    // public function items(){
    //     $this->hasMany(CartItem::class);
    // }
}
