<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Helper;
use Validator;
use DB;
use Redirect;
use URL;
use DateTime;
use App\Models\Content;
use App\Models\ContactInfo;
use App\Models\Inbox;
use App\Models\WelcomeInfo;
use Mail;
use Session;
use Response;

class WebsiteController extends Controller
{

    public function __construct()
    {

        Validator::extend('sumEqual', function ($attribute, $value, $parameters) {

            $sum = $parameters[1];
            if ($sum == $value) {
                return true;
            }

            return false;
        });

    }

    public function welcomeInfo(Request $request)
    {
        $targetArr = WelcomeInfo::select('title', 'content')->first();
        return view('website.frontend.template.welcomeInfo', compact('targetArr'));
    }

    public function contentDetail(Request $request, $id)
    {
        $target = Content::find($id);
        return view('website.frontend.template.contentDetail', compact('target'));
    }

    public function contentDownloadFile(Request $request)
    {
        return Helper::contentFromsDownload($request);
    }

    public function contactUs(Request $request)
    {
        $min  = 1;
        $max  = 9;
        $num1 = rand($min, $max);
        $num2 = rand($min, $max);
        $sum  = $num1 + $num2;

        $targetInfo = ContactInfo::first();
        return view('website.frontend.template.contactUs', compact('targetInfo', 'num1', 'num2', 'sum'));
    }


    public function contactFormSubmit(Request $request)
    {
        $rules = $message = array();
        $rules = [
            'name' => 'required',
            'phone' => 'required|unique:members_req',
            'email' => 'required|email|unique:members_req',
            'message' => 'required',
            'captcha' => 'required|same:sum',
        ];
        $message = [
            'captcha.same' => 'Your input result does not match the sum of those two numbers',
            'captcha.required' => 'The sum of those two numbers field is required',
            'name.required' => 'The full name field is required.',
            'phone.required' => 'The phone field is required.',
            'email.required' => 'The email field is required.',
            'message.required' => 'The message field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $message);

        if ($validator->fails()) {
            return Redirect::to('/contact-us')
                ->withErrors($validator)
                ->withInput($request->all());
        }
        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated)
        $validatedData = array_merge($request->all(), $validatedData);

        $target = Inbox::create($validatedData);

        if ($target) {
            Session::flash('success', trans('english.YOUR_MESSAGE_SUBMITTED_SUCCESSFULLY'));
            return Redirect::to('/contact-us');
        } else {
            Session::flash('error', trans('english.COULD_NOT_BE_SUBMITTED_SUCCESSFULLY'));
            return Redirect::to('/contact-us');
        }
    }
}
