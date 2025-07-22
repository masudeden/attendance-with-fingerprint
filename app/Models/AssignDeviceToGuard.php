<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AssignDeviceToGuard extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'assign_device_to_guard';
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
            return $query->where('mobile_no', 'LIKE', '%' . $searchText . '%')
                ->orWhere('device_id', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }

    // Define a scope for guard check
    public function scopeGuard($query, $guard)
    {
        if (!empty($guard)) {
            return $query->where('guard_api_parent_key', $guard);
        }
        return $query;
    }

    public function deviceGuard()
    {
        return $this->belongsTo(Guard::class, 'guard_api_parent_key', 'api_parent_key');
    }
}
