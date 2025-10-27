<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Robot extends Model
{
    protected $fillable = ['name','type_robot','quantification_count','taux_profil'];
}
