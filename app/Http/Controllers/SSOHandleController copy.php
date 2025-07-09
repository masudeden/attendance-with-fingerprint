<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MemberToProject;
use App\Models\Project;
use Firebase\JWT\BeforeValidException;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\SignatureInvalidException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use UnexpectedValueException;

class SSOHandleController extends Controller
{

    public function ssoLaunch($slug)
    {
        // Validate the user is logged in
        $member = Auth::guard('members')->user();
        if (empty($member)) {
            Session::flash('error', __('bangla.আপনি লগইন করেননি, অনুগ্রহ করে লগইন করুন'));
            return redirect()->route('members.sign-in');
        }

        // Validate the member has assigned projects
        $assignedProjects = MemberToProject::where('member_id', $member->id)->pluck('project_id')->toArray();
        if (empty($assignedProjects)) {
            Session::flash('error', __('bangla.আপনাকে কোন প্রজেক্টে অ্যাসাইন করা হয়নি'));
            return redirect()->route('members.dashboard');
        }

        // Validate the project exists and is active
        $project = Project::where('slug', $slug)->where('status', '1')->first();
        if (empty($project)) {
            Session::flash('error', __('bangla.প্রজেক্টটি পাওয়া যায়নি'));
            return redirect()->route('members.dashboard');
        }

        // Validate the member is assigned to the project
        if (!in_array($project->id, $assignedProjects)) {
            Session::flash('error', __('bangla.আপনাকে এই প্রজেক্টে অ্যাসাইন করা হয়নি'));
            return redirect()->route('members.dashboard');
        }

        // Get new session ID
        $sessionId = session()->getId();

        // Check if session is now saved
        $session = DB::table('sessions')->where('id', $sessionId)->first();

        //JWT token payload
        $payload = [
            'iss' => URL::to('/'), // issuer
            'aud' => $project->login_url, // audience (the project URL)
            'iat' => now()->timestamp, // token creation time
            'exp' => now()->addMinutes(10)->timestamp, // token expiration time
            // 'exp' => now()->addSeconds(10)->timestamp, // token expiration time
            'jti' => bin2hex(random_bytes(16)), // JWT ID (unique identifier for the token)

            // Additional payload data
            'action' => 'login',
            'table_name' => $project->table_name,
            'username_column' => $project->username_column,
            'username' => $member->username,
            'status_check' => $project->status_check ?? 'no',
            'status_column' => $project->status_column ?? 'status',
            'status_value' => $project->status_value ?? '1',
            'guard' => $project->login_guard ?? 'web',
            'success_redirect_url' => $project->success_redirect_url,
            'error_redirect_url' => URL::to('/members-dashboard'),
            'project_slug' => $project->slug,
        ];

        try {
            // Generate JWT token using the SSO secret key
            $jwtSecret = env('SSO_SECRET');
            $token = JWT::encode($payload, $jwtSecret, 'HS256');
            // redirect URL with token
            $redirectUrl = $project->login_url . '?token=' . urlencode($token) . '&device_token=' . (!empty($session) ? $session->device_token : null);

            return redirect()->away($redirectUrl);
        } catch (\Exception $e) {
            Log::error('SSO টোকেন জেনারেট করতে সমস্যা: ' . $e->getMessage());
            Session::flash('error', __('bangla.এসএসও প্রক্রিয়া সম্পন্ন করতে সমস্যা হয়েছে, অনুগ্রহ করে আবার চেষ্টা করুন'));
            return redirect()->route('members.dashboard');
        }
    }

    public function logout(Request $request)
    {
        $member = Auth::guard('members')->user();

        if (!$member) {
            Session::flash('error', __('bangla.আপনি লগইন করেননি, অনুগ্রহ করে লগইন করুন'));
            return redirect()->route('members.sign-in');
        }

        $assignedProjects = MemberToProject::where('member_id', $member->id)->pluck('project_id')->toArray();
        $projects = Project::whereIn('id', $assignedProjects)
            ->where('status', '1')
            ->orderBy('order', 'asc')
            ->get();

        $logoutUrls = [];
        $jwtSecret = env('SSO_SECRET');


        // Get new session ID
        $sessionId = session()->getId();

        // Check if session is now saved
        $session = DB::table('sessions')->where('id', $sessionId)->first();
        $deviceToken = !empty($session) ? $session->device_token : null;


        foreach ($projects as $project) {
            $payload = [
                'iss' => URL::to('/'),
                'aud' => $project->project_url,
                'iat' => now()->timestamp,
                'exp' => now()->addMinutes(10)->timestamp,
                'jti' => bin2hex(random_bytes(16)),
                'action' => 'logout',
                'username' => $member->username,

                'table_name' => $project->table_name,
                'username_column' => $project->username_column,
                'username' => $member->username,
                'status_check' => $project->status_check ?? 'no',
                'status_column' => $project->status_column ?? 'status',
                'status_value' => $project->status_value ?? '1',
                'guard' => $project->login_guard ?? 'web',
                'logout_param' => $request->logout_mode ?? '',
                'ip' => $request->ip(),
            ];

            $token = JWT::encode($payload, $jwtSecret, 'HS256');
            $logoutUrls[] = $project->project_url . '/sso-logout' . '?token=' . urlencode($token) . '&device_token=' . $deviceToken;
        }


        if ($request->logout_mode == 'all-project-all-device') {
            DB::table('sessions')
                ->where('user_id', $member->id)
                ->delete();
        }

        if ($request->logout_mode == 'all-project') {
            // Logout from parent project

            DB::table('sessions')
                ->where('user_id', $member->id)
                ->where('device_token', $deviceToken)
                ->delete();
        }
        Log::info('logoutUrls:', $logoutUrls);
        // Return a view that logs out from child projects via JS
        return view('website.frontend.template.members.logout-silent', [
            'logoutUrls' => $logoutUrls,
            'redirectUrl' => route('members.sign-in'),
        ]);
    }














    public function handleSSOParentAndSiblingLogoutApi(Request $request)
    {

        $username = $request->input('username');
        $deviceToken = $request->input('device_token');
        if (empty($username)) {
            return response()->json([
                'status' => false,
                'message' => "Username is required",
            ], 400);
        }

        $member = Member::where('username', $username)->first();
        if (empty($member)) {
            return response()->json([
                'status' => false,
                'message' => "User not found",
            ], 404);
        }

        $assignedProjects = MemberToProject::where('member_id', $member->id)->pluck('project_id')->toArray();
        if (empty($assignedProjects)) {
            Log::info('SSO logout attempted for user: ' . $member->username . ' but no projects assigned.');
            return response()->json([
                'status' => false,
                'message' => "No projects assigned",
            ], 404);
        }

        $projects = Project::whereIn('id', $assignedProjects)
            ->where('status', '1')
            ->orderBy('order', 'asc')
            ->get();


        $logoutUrls = [];
        $jwtSecret = env('SSO_SECRET');

        foreach ($projects as $project) {
            $payload = [
                'iss' => URL::to('/'),
                'aud' => $project->project_url,
                'iat' => now()->timestamp,
                'exp' => now()->addMinutes(10)->timestamp,
                'jti' => bin2hex(random_bytes(16)),
                'action' => 'logout',
                'username' => $member->username,

                'table_name' => $project->table_name,
                'username_column' => $project->username_column,
                'username' => $member->username,
                'status_check' => $project->status_check ?? 'no',
                'status_column' => $project->status_column ?? 'status',
                'status_value' => $project->status_value ?? '1',
                'guard' => $project->login_guard ?? 'web',
                'logout_param' => $request->logout_mode ?? '',
                'ip' => $request->ip(),
            ];

            $token = JWT::encode($payload, $jwtSecret, 'HS256');
            $logoutUrls[] = $project->project_url . '/sso-logout' . '?token=' . urlencode($token) . '&device_token=' . $deviceToken;
        }
        Log::info('Current session id:' . session()->getId());
        // Logout from parent project
        DB::table('sessions')
            ->where('user_id', $member->id)
            ->where('device_token', $deviceToken)
            ->delete();

        Log::info('SSO logout initiated for user: ' . $member->username . ' from IP: ' . $request->ip());


        return response()->json([
            'status' => true,
            'logoutUrls' => $logoutUrls,
            'message' => "SSO logout successful for username: " . $member->username,
        ]);
    }
}
