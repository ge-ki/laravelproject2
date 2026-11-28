<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class addtrainer extends Authenticatable
{
    protected $table = 'addtrainers';
     protected $fillable = [
         'firstname',
        'lastname',
        'mobile',
        'age',
        'experience',
        'salary',
        'shift',
        'username',
        'password',
    ];

     protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $casts = [
    'is_approved' => 'boolean',
];
 
}
