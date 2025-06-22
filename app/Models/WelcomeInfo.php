<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class WelcomeInfo extends Model {

	protected $table = 'welcome_info';
        public $timestamps = true;

        public static function boot()
        {
            parent::boot();
            static::creating(function($post)
            {
                $post->created_by = isset(Auth::user()->id) ? Auth::user()->id : null;
                $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
            });

            static::updating(function($post)
            {
                $post->updated_by = isset(Auth::user()->id) ? Auth::user()->id : null;
            });

        }

}
