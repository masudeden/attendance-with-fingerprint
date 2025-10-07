<?php

namespace App\Http\Controllers;

use App\Models\ContactInfo;
use Illuminate\Support\Facades\Cache;

class FrontendAutoLoaderController extends Controller
{
    public static function getOthersInfo()
    {
        $contactInfo = Cache::remember('contactInfo', 60 * 24, fn() => ContactInfo::where('status_id', 1)->orderBy('order', 'asc')->first());

        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $device = null;

        if (strpos($userAgent, 'com.example.avmis_admin') !== false) {
            $device = "Mobile App";
        } elseif (strpos($userAgent, 'Android') !== false || strpos($userAgent, 'iPhone') !== false) {
            $device = "Mobile device";
        } else {
            $device = "Web browser";
        }

        return [
            'contactInfo' => $contactInfo,
            'device' => $device,
            'userAgent' => $userAgent,
        ];
    }
}
