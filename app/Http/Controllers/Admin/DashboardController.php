<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\User;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        //Get Current date time
        $nowDateObj = new DateTime();
        $currentDateTime = $nowDateObj->format('Y-m-d H:i:s');
        $currentDate = $nowDateObj->format('Y-m-d');

        $userInfoArr = User::where('id', Auth::user()->id)->first();
        $data['userInfoArr'] = $userInfoArr;

        $countingArr = DB::selectOne("
        SELECT
            (SELECT COUNT(*) FROM users WHERE status = '1') as totalUser,
            (SELECT COUNT(*) FROM projects WHERE status = '1') as totalProject,
            (SELECT COUNT(*) FROM members WHERE status = '1') as totalMembers
    ");

        // Convert object to an array
        $countingArr = (array) $countingArr;

        $data['totalUser'] = $countingArr['totalUser'];
        $data['totalProject'] = $countingArr['totalProject'];
        $data['totalMembers'] = $countingArr['totalMembers'];

        return view('dashboard.dashboard-view', $data);
    }
}
