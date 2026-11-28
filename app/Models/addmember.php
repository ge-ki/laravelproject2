<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;


use Illuminate\Database\Eloquent\Model;

class addmember extends Authenticatable
{
        protected $fillable = [
            'package_id',
            'memberfirstname',
            'memberlastname',
            'membermobile',
            'memberage',
            'experiencepackage',
            'membertrainer',
            'username',
            'password',
            'profilepicture'
        ];
    
        protected $hidden = [
            'password',
            'remember_token',
        ];
        public function package()
    {
        return $this->belongsTo(addpackage::class, 'package_id');
    }
}
