<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class addattendance extends Model
{
    protected $table = 'addattendances';

    protected $fillable = [
        'member_id',
        'attendance_date',
    ];

    protected $casts = [
        'attendance_date' => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(addmember::class, 'member_id');
    }
}
