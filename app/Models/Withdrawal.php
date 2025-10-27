<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $fillable = ['user_id','amount','adresse_crypto','statut','tx_hash','network'];
 
    public function user() { return $this->belongsTo(User::class); }
}
