<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class addpackage extends Model
{
     protected $fillable = [
         'packagename',
        'packagedescription',
        'packageamount',
        'packageduration',
        
    ];

     protected $hidden = [
        'password',
        'remember_token',
    ];
}
