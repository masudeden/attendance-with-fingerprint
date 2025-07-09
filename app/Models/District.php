<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class District extends Model
{

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'districts';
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


    public function scopeSearch($query, $searchText)
    {
        if (!empty($searchText)) {
            return $query->where('name', 'LIKE', '%' . $searchText . '%')
                ->orWhere('name_bn', 'LIKE', '%' . $searchText . '%')
                ->orWhere('geo_code', 'LIKE', '%' . $searchText . '%');
        }
        return $query;
    }

    // Define a scope for status check
    public function scopeStatus($query, $status)
    {
        if (isset($status)) {
            return $query->where('status', $status);
        }
        return $query;
    }

    public function scopeSearchDivisionWise($query, $divisionId)
    {
        if (!empty($divisionId)) {
            return $query->whereHas('range.division', function ($q) use ($divisionId) {
                $q->where('division_id', $divisionId);
            });
        }
        return $query;
    }

    public function scopeSearchRangeWise($query, $rangeId)
    {
        if (!empty($rangeId)) {
            return $query->whereHas('range', function ($q) use ($rangeId) {
                $q->where('range_id', $rangeId);
            });
        }
        return $query;
    }

    public function range()
    {
        return $this->belongsTo('App\Models\Range', 'range_id');
    }
    public function division()
    {
        return $this->belongsTo('App\Models\Division', 'division_id');
    }
    public function cityCorporations()
    {
        return $this->hasMany(CityCorporation::class, 'district_id', 'id');
    }

    public function pourashavas()
    {
        return $this->hasMany(Pourashava::class, 'district_id', 'id');
    }
}
