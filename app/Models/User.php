<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable {

    use Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $hidden = array('password', 'remember_token');
    protected $guarded = ['id'];

    //disable the created_at and updated_at columns
    public $timestamps = true;

    public static function boot() {
        parent::boot();
        static::creating(function($post) {
            $post->created_by = isset(Auth::user()->id) ? Auth::user()->id : null;
            $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
        });

        static::updating(function($post) {
            $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
        });
    }

    // Define a scope for searching by title
    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('users.full_name', 'LIKE', '%' . $searchText . '%')
            ->orWhere('users.username', 'LIKE', '%' . $searchText . '%')
            ->orWhere('users.email', 'LIKE', '%' . $searchText . '%')
            ->orWhere('users.phone_no', 'LIKE', '%' . $searchText . '%')
            ->orWhere('user_groups.name', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }

    // Define a scope for status check
    public function scopeStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('users.status', $status);
        }
        return $query;
    }

    public function scopeSearchUserGroupTypeWise($query, $userGroupTypeId)
    {
        if (!empty($userGroupTypeId)) {
            return $query->whereHas('userGroupType', function ($q) use ($userGroupTypeId) {
                $q->where('user_group_type_id', $userGroupTypeId);
            });
        }
        return $query;
    }

    public function scopeSearchUserGroupWise($query, $userGroupId)
    {
        if (!empty($userGroupId)) {
            return $query->whereHas('userGroup', function ($q) use ($userGroupId) {
                $q->where('user_group_id', $userGroupId);
            });
        }
        return $query;
    }

    public function scopeSearchRankWise($query, $rankId)
    {
        if (!empty($rankId)) {
            return $query->whereHas('rank', function ($q) use ($rankId) {
                $q->where('rank_id', $rankId);
            });
        }
        return $query;
    }
    public function userGroup() {
        return $this->belongsTo('App\Models\UserGroup', 'user_group_id');
    }

    public function userGroupType()
    {
        return $this->belongsTo('App\Models\UserGroupType', 'user_group_type_id');
    }

    public function rank() {

        return $this->belongsTo('App\Models\Rank', 'rank_id');
    }

    public function appointment() {
        return $this->belongsTo('App\Models\Appointment', 'appointment_id');
    }

    public function designation() {
        return $this->belongsTo('App\Models\Designation', 'designation_id');
    }

    public function directorate() {
        return $this->belongsTo('App\Models\Directorate', 'directorate_id');
    }
        public function userPermission()
    {
        return $this->hasOne('App\Models\UserPermission', 'user_id');
    }
}
