<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberGroupPermission extends Model
{

    protected $primaryKey = 'id';
    protected $table = 'member_group_permissions';
    protected $guarded = ['id'];
    public $timestamps = false;

}
