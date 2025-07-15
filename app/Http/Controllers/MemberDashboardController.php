<?php

namespace App\Http\Controllers;

use App\Models\MemberToProject;
use App\Models\Project;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class MemberDashboardController extends Controller
{

    public function memberDashboard(Request $request)
    {
        $member = Auth::guard('members')->user();

        $assignedProjects = MemberToProject::where('member_id', $member->id)->pluck('project_id')->toArray();
        $projects = Project::whereIn('id', $assignedProjects)
            ->where('status', '1')
            ->orderBy('order', 'asc')
            ->get();

        if ($request->has('error')) {
            Session::flash('error',  $request->error);
        }
        $totalNotification = 0;
        return view('website.frontend.template.members.members-dashboard', compact('projects', 'totalNotification'));
    }
}
