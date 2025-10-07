<?php

namespace App\Http\Controllers;

use App\Models\Guard;
use App\Models\GuardWiseMember;
use Illuminate\Http\Request;

class GuardWiseMemberController extends Controller
{
    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $guardList = Guard::where('status', 1)->orderBy('id', 'desc')->pluck('guard_name', 'api_parent_key')->prepend(__('english.SELECT_GUARD_OPT'), '')->toArray();

        // load the view and pass the designation index
        return view('guardWiseMember.index')->with(compact('qpArr', 'guardList'));
    }

    public function getMember(Request $request)
    {
        $memberList = GuardWiseMember::with('member.fingerPrint')
            ->where('guard_api_parent_key', $request->guard_id)
            ->get();

        $html = view('guardWiseMember.getMember', compact('memberList'))->render();
        return response()->json(compact('html'));
    }
}
