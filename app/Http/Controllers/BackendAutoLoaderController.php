<?php

namespace App\Http\Controllers;

use App\Models\BrowsingHistory;
use App\Models\ContactInfo;
use Helper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class BackendAutoLoaderController extends Controller
{
    public static function browsingHistorySave()
    {
        //start Browsing_history update
        $currentControllerFunction = Route::currentRouteAction();
        $currentCont = preg_match('/([a-z]*)@/i', request()->route()->getActionName(), $currentControllerFunction);
        $controllerName = "";
        if (isset($currentControllerFunction[1])) {
            $controllerName = str_replace('Controller', '', $currentControllerFunction[1]);
        }
        $methodName = Route::getCurrentRoute()->getActionMethod();

        $target = BrowsingHistory::where('user_id', Auth::user()->id)->orderBy('login_at', 'desc')->first();
        $pageList = [];
        if (!empty($target->pages)) {
            $pageList = json_decode($target->pages, true);
        }
        // $pageName = __('traffic.' . strtoupper($controllerName . '_' . $methodName));
        $pageName = $controllerName . ' ' . ucfirst(strtolower($methodName));

        if (!empty($pageList)) {
            if (!empty($pageList['pages'])) {
                if (!in_array($pageName, $pageList['pages'])) {
                    array_push($pageList['pages'], $pageName);
                }
                $pages = $pageList;
            }
        } else {
            $pages['pages'][1] = $pageName;
        }
        $pageJson = json_encode($pages);
        if (!empty($target)) {
            BrowsingHistory::where('id', $target->id)->update(['pages' => $pageJson]);
        }
        //end Browsing_history update
    }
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
