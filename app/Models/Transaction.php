<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id','crypto','statut','type','tx_hash','payment_id',
        'from_address','to_address','token','payment_method'
    ];
    
    public function user() { return $this->belongsTo(User::class); }
}
