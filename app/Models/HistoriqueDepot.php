<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriqueDepot extends Model
{
    protected $table = 'historique_depot';

    protected $fillable = ['user_id','amount','address','tx_hash','payment_id'];
   
    public function user() { return $this->belongsTo(User::class); }
}
