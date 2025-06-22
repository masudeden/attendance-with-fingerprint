<?php
namespace App\Http\Controllers;

use App\Models\WelcomeInfo;
use Illuminate\Http\Request;
use Auth;
use DB;
use URL;
use Session;
use Redirect;
use Helper;
use File;
use Validator;
use Response;

class WelcomeInfoController extends Controller {

    public function index(Request $request) {

        $welcomeInfoArr = WelcomeInfo::first();

        // load the view and pass the rank index
        return view('website.welcomeInfo.index', compact('welcomeInfoArr'));
    }



    public function update(Request $request) {
        $totalRow = WelcomeInfo::all()->count();
        if(empty($totalRow)){
           $target = new WelcomeInfo;
        }else{
            $target = WelcomeInfo::find(1);
        }
        $target->title =  $request->title;
        $target->content =  e($request->content);

        if ($target->save()) {
            Session::flash('success', __('english.WELCOME_INFO') . __('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('welcomeInfo');
        } else {
            Session::flash('error',  __('english.WELCOME_INFO') .  __('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('welcomeInfo');
        }

    }

}
?>
