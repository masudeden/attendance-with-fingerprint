<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Guard extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'guards';
    protected $guarded = ['id'];
    public $timestamps = true;

    public static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            $post->created_by = isset(Auth::user()->id) ? Auth::user()->id : null;
            $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
        });

        static::updating(function ($post) {
            $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
        });
    }

    // Define a scope for searching by title
    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('guard_name', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }

    // Define a scope for status check
    public function scopeStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('status', $status);
        }
        return $query;
    }

    public function assignedDevice()
    {
        return $this->hasOne(AssignDeviceToGuard::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }
    public function upazila()
    {
        return $this->belongsTo(Upazila::class, 'upazila_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
