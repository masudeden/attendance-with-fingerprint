<?php

namespace App\Http\Controllers;

use Validator;
use App\Exports\ExcelExport;
use App\Models\LogHistory;
use App\Models\User;
use DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class LoginReportController extends Controller
{

    public function index(Request $request)
    {
        $userList = ['' => __('english.SELECT_USER_OPT')] + User::join('history_logging', 'history_logging.user_id', 'users.id')
            ->leftJoin('ranks', 'ranks.id', '=', 'users.rank_id')
            ->where('history_logging.type_id', 1)
            ->selectRaw("CONCAT(COALESCE(ranks.code, ''), ' ', users.full_name) AS full_name, users.id as user_id")
            ->pluck('full_name', 'user_id')
            ->toArray();

        $targetArr = [];
        if ($request->generate == 'true') {
            $loginHistory = LogHistory::select('*');

            // Apply the date range filter
            if (!empty($request->from_date) && !empty($request->to_date)) {
                $fromDate = Carbon::parse($request->from_date)->startOfDay(); // 2025-01-16 00:00:00
                $toDate = Carbon::parse($request->to_date)->endOfDay(); // 2025-02-16 23:59:59
                $loginHistory = $loginHistory->whereBetween('history_logging.login_date', [$fromDate, $toDate]);
            }

            $loginHistory = $loginHistory->where('type_id', '1');

            $loginHistory = $loginHistory->orderBy('history_logging.login_date', 'desc')->get();
            $totalLogArr = [];
            if ($loginHistory->isNotEmpty()) {
                foreach ($loginHistory as $loginResult) {
                    $totalLogArr[$loginResult->login_date][$loginResult->user_id] = !empty($loginResult->login_info) ? json_decode($loginResult->login_info, true) : '';
                }
            }

            $i = 1;
            $targetArr = [];

            if (!empty($totalLogArr)) {
                foreach ($totalLogArr as $date => $userDataArr) {

                    foreach ($userDataArr as $userId => $userDetailsArr) {
                        foreach ($userDetailsArr as $uniquKey => $logData) {
                            $targetArr[$i]['date'] = $date;
                            $targetArr[$i]['affected_user_id'] = $userId;
                            $targetArr[$i]['ip_address'] = $logData['browser_ip'];
                            $targetArr[$i]['browser'] = $logData['browser'];
                            $targetArr[$i]['operating_system'] = $logData['operating_system'];
                            $targetArr[$i]['login_datetime'] = $logData['login_datetime'];
                            $targetArr[$i]['logout_datetime'] = $logData['logout_datetime'];
                            $i++;
                        }
                    }
                }
            }

            if ($request->view == 'print') {
                return view('report.loginReport.printLoginReport')->with(compact('targetArr', 'request', 'userList'));
            } else if ($request->view == 'pdf') {
                $pdf = pdf::loadView('report.loginReport.printLoginReport', compact('targetArr', 'request', 'userList'))
                    ->setPaper('a4', 'portrait')
                    ->setOption(['defaultFont' => 'sans-serif']);
                return $pdf->download('LoginLogoutReport.pdf');
            } else if ($request->view == 'excel') {
                $viewFile = 'report.loginReport.printLoginReport';
                $downLoadFileName = 'LoginLogoutReport.xlsx';
                $data['targetArr'] = $targetArr;
                $data['request'] = $request;
                $data['userList'] = $userList;
                return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
            }
        }
        return view('report.loginReport.loginReport')->with(compact('targetArr', 'request', 'userList'));
    }

    public function generate(Request $request)
    {
        $rules = [
            'from_date' => 'required',
            'to_date' => 'required',
        ];
        if (!empty($request->from_date) && !empty($request->to_date)) {
            if ($request->from_date > $request->to_date) {
                $rules = [
                    'to_date' => ['after_or_equal:from_date'],
                ];
            }
        }
        $validator = Validator::make($request->all(), $rules);

        $url = 'from_date=' . $request->from_date . '&to_date=' . $request->to_date;
        if ($validator->fails()) {
            return redirect('login-logout-report?' . $url)->withErrors($validator);
        }
        return redirect('login-logout-report?generate=true&' . $url);
    }
}
