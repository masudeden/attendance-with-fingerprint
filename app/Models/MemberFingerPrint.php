<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberFingerPrint extends Model
{
    protected $table = 'member_finger_prints';
    protected $guarded = ['id'];
    public $timestamps = true;
}
