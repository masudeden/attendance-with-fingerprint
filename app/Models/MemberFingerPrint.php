<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberFingerPrint extends Model
{
    protected $table = 'member_finger_prints';
    protected $fillable = [
        'mobile_no','fp_template','device_id','captured_at'
    ];
    protected $casts = [
        'captured_at' => 'datetime',
    ];
}

