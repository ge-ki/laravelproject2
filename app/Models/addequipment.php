<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class addequipment extends Model
{
    protected $fillable = [
         'equipmentname',
        'equipmentdescription',
        'equipmentprice',
        'equipmentunit',
        'equipmentpicture'
    ];

     protected $hidden = [
        'password',
        'remember_token',
    ];
}
