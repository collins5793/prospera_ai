<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Refferal extends Model
{
    protected $fillable = ['parrain_id','filleul_id_1','filleul_id_1_v','filleul_id_2','filleul_id_2_v'];

    
    public function parrain() { return $this->belongsTo(User::class,'parrain_id'); }
}
