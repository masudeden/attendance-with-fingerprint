<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendance';
    protected $guarded = ['id'];
    public $timestamps = false;


    public function member()
    {
        return $this->belongsTo('App\Models\Member', 'member_id');
    }
}
