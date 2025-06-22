<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MemberQuotaSetup;
use App\Models\Slide;
use App\Models\WelcomeInfo;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{

    public function home(Request $request)
    {
        $data['slider'] = Cache::remember('slider', 60, fn() => Slide::select('caption', 'img_d_x')->where('status_id', 1)->orderBy('order', 'asc')->get());
        $data['welcomeInfo'] = Cache::remember('welcomeInfo', 60, fn() => WelcomeInfo::first());
        
        return view('website.frontend.template.homePage', $data);
    }
    private function truncateString($str, $chars, $to_space, $replacement = "...")
    {
        if ($chars > strlen($str))
            return $str;

        $str = substr($str, 0, $chars);
        $space_pos = strrpos($str, " ");
        if ($to_space && $space_pos >= 0)
            $str = substr($str, 0, strrpos($str, " "));

        return ($str . $replacement);
    }
    public function javacriptEnable()
    {
        return view('website.frontend.template.javacriptEnable');
    }
}
