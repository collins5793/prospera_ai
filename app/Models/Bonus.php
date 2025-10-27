<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bonus extends Model
{
    protected $fillable = ['user_id','type_bonus','amount'];
    
    public function user() { return $this->belongsTo(User::class); }
}
