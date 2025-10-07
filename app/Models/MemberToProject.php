<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class MemberToProject extends Model
{

    protected $table = 'member_to_projects';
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

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }
}
