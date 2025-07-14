<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\HasApiTokens;

class Member extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'members';
    protected $guarded = ['id'];
    public $timestamps = true;


    public static function boot()
    {
        parent::boot();
        // static::creating(function ($post) {
        //     $post->created_by = isset(Auth::user()->id) ? Auth::user()->id : null;
        //     $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
        // });

        static::updating(function ($post) {
            $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
        });
    }

    // Define a scope for searching by title
    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('name_en', 'LIKE', '%' . $searchText . '%')
                ->orWhere('name_bn', 'LIKE', '%' . $searchText . '%')
                ->orWhere('username', 'LIKE', '%' . $searchText . '%')
                ->orWhere('mobile_no', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }

    public function scopeSearchProjectWise($query, $projectId)
    {
        return $query->whereHas('projects', function ($q) use ($projectId) {
            $q->where('project_id', $projectId);
        });
    }

    public function scopeSearchGroupWise($query, $groupId)
    {
        return $query->where('member_group_id', $groupId);
    }
    public function scopeSearchTypeWise($query, $typeId)
    {
        return $query->where('member_type_id', $typeId);
    }
    public function scopeSearchAttendanceTypeWise($query, $attendanceTypeId)
    {
        return $query->where('attendance_type_id', $attendanceTypeId);
    }
    public function scopeSearchAvailableForAttendance($query, $availableForAttendance)
    {
        return $query->where('available_for_attendance', $availableForAttendance);
    }
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
    public function memberGroup()
    {
        return $this->belongsTo('App\Models\MemberGroup', 'member_group_id');
    }

    public function memberType()
    {
        return $this->belongsTo('App\Models\MemberType', 'member_type_id');
    }
    public function attendanceType()
    {
        return $this->belongsTo('App\Models\AttendanceType', 'attendance_type_id');
    }

    public function attendance()
    {
        return $this->hasOne(Attendance::class, 'member_id');
    }

    public function memberGuard()
    {
        return $this->hasOne(GuardWiseMember::class, 'member_id');
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'member_to_projects');
    }

    public function commander()
    {
        return $this->hasOne(GuardToCommander::class);
    }

    public function fingerPrint()
    {
        return $this->hasOne(MemberFingerPrint::class);
    }
}
