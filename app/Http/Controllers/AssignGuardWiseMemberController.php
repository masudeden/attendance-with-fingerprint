<?php

namespace App\Http\Controllers;

use App\Models\Guard;
use App\Models\GuardWiseMember;
use App\Models\MemberToProject;
use App\Models\Project;
use Illuminate\Http\Request;

class AssignGuardWiseMemberController extends Controller
{

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $projectList = Project::orderBy('order', 'asc')->pluck('title', 'id')->prepend(__('english.SELECT_PROJECT_OPT'), '')->toArray();
        $guardList = ['' => __('english.SELECT_GUARD_OPT')];

        // load the view and pass the designation index
        return view('assignGuardWiseMember.index')->with(compact('qpArr', 'guardList', 'projectList'));
    }

    public function getGuard(Request $request)
    {
        $guardList = Guard::where('status', 1)
            ->where('project_id', $request->project_id)
            ->pluck('guard_name', 'id')
            ->prepend(__('english.SELECT_GUARD_OPT'), '')
            ->toArray();

        $html = view('assignGuardWiseMember.getGuard', compact('guardList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getMember(Request $request)
    {
        $guardId = $request->guard_id;
        $member = MemberToProject::with('member')->where('project_id', $request->project_id)->get();

        $previousWardDataArr = GuardWiseMember::where('guard_id', $guardId)->pluck('member_id')->toArray();

        // dd($previousWardDataArr);

        $previousDataArr =  GuardWiseMember::with('member')
            // ->where('union_to_ward_setup.union_id', $unionId)
            // ->join('wards', 'wards.id', '=', 'union_to_ward_setup.ward_id')
            ->orderBy('id', 'asc')->get();

        $html = view('assignGuardWiseMember.getMember', compact('member', 'previousWardDataArr'))->render();
        $prevMemberList = view('assignGuardWiseMember.getPrevMemberList', compact('previousDataArr'))->render();
        return response()->json(['html' => $html, 'prevMemberList' => $prevMemberList,]);
    }
}
