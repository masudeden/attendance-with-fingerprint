<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\LogHistory;
use App\Models\Member;
use App\Models\MemberNidInfo;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;
use DB;

class LogReportController extends Controller
{

    public function index(Request $request, $typeId)
    {
        $targetArr = $affectedList = [];

        $userList = User::leftJoin('ranks', 'ranks.id', '=', 'users.rank_id')
            ->withTrashed()
            ->select(
                DB::raw("CONCAT(COALESCE(ranks.code, ''), ' ', users.full_name) AS full_name"),
                'users.id as id'
            )
            ->pluck('full_name', 'id')
            ->toArray();

        $userList = ['' => __('english.SELECT_USER_OPT')] + $userList;

        if ($request->generate == 'true') {
            if ($typeId == '2') {
                $affectedList = User::withTrashed()->pluck('full_name', 'id')->toArray();
            } elseif ($typeId == '3') {
                $affectedList = Member::pluck('name_en', 'id')->toArray();
            }

            $loginHistory = LogHistory::select('*');

            // Apply the date range filter
            if (!empty($request->from_date) && !empty($request->to_date)) {
                $fromDate = Carbon::parse($request->from_date)->startOfDay(); // 2025-01-16 00:00:00
                $toDate = Carbon::parse($request->to_date)->endOfDay(); // 2025-02-16 23:59:59
                $loginHistory = $loginHistory->whereBetween('history_logging.login_date', [$fromDate, $toDate]);
            }
            $loginHistory = $loginHistory->where('type_id', $typeId)
                ->orderBy('history_logging.login_date', 'desc');
            if (!empty($request->user_id)) {
                $loginHistory = $loginHistory->where('history_logging.user_id', $request->user_id)
                    ->orderBy('history_logging.login_date', 'desc');
            }
            $loginHistory = $loginHistory->get();

            //Prepare Final Array
            $totalLogArr = [];
            if ($loginHistory->isNotEmpty()) {
                foreach ($loginHistory as $loginResult) {
                    $totalLogArr[$loginResult->login_date][$loginResult->user_id] = !empty($loginResult->login_info) ? json_decode($loginResult->login_info, true) : '';
                }
            }

            $i = 1;
            if (!empty($totalLogArr)) {
                foreach ($totalLogArr as $date => $userDataArr) {
                    foreach ($userDataArr as $userId => $userDetailsArr) {
                        foreach ($userDetailsArr as $uniquKey => $logData) {
                            $targetArr[$i]['date'] = $date ?? '';
                            $targetArr[$i]['affected_user_id'] = $logData['user_id'] ?? '';
                            $targetArr[$i]['reforming_user_id'] = $userId ?? null;
                            $targetArr[$i]['report'] = $logData['report'] ?? '';
                            $targetArr[$i]['action'] = $logData['action'] ?? '';
                            $targetArr[$i]['date_time'] = $logData['date_time'] ?? '';
                            $targetArr[$i]['operating_system'] = $logData['operating_system'] ?? '';
                            $targetArr[$i]['browser'] = $logData['browser'] ?? '';
                            $targetArr[$i]['ip_address'] = $logData['ip_address'] ?? '';
                            $i++;
                        }
                    }
                }
            }
        }

        if ($request->view == 'print') {
            return view('report.logReport.printLogReport')->with(compact('targetArr', 'request', 'userList', 'affectedList', 'typeId'));
        } else if ($request->view == 'pdf') {
            $pdf = pdf::loadView('report.logReport.printLogReport', compact('targetArr', 'request', 'userList', 'affectedList', 'typeId'))
                ->setPaper('a4', 'portrait')
                ->setOption(['defaultFont' => 'sans-serif']);
            return $pdf->download('LogReport.pdf');
        } else if ($request->view == 'excel') {
            $viewFile = 'report.logReport.printLogReport';
            $downLoadFileName = 'LogReport.xlsx';
            $data['targetArr'] = $targetArr;
            $data['request'] = $request;
            $data['userList'] = $userList;
            $data['affectedList'] = $affectedList;
            $data['typeId'] = $typeId;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
        }

        return view('report.logReport.logReport')->with(compact('targetArr', 'request', 'userList', 'affectedList', 'typeId'));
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

        $url = 'from_date=' . $request->from_date . '&to_date=' . $request->to_date . '&user_id=' . $request->user_id;
        if ($validator->fails()) {
            return redirect('log-report/' . $request->type_id . '?' . $url)->withErrors($validator);
        }
        return redirect('log-report/' . $request->type_id . '?generate=true&' . $url);
    }
}
