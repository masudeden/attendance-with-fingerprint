<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Daily attendance report for an individual Ansar by mobile number.
     *
     * Query params:
     * - mobile_no (required)   -> 01XXXXXXXXX ( +88 also accepted )
     * - from (optional, Y-m-d) -> defaults to today (Asia/Dhaka)
     * - to   (optional, Y-m-d) -> defaults to today (Asia/Dhaka)
     *
     * Response:
     * {
     *   "status": true,
     *   "data": [
     *     {
     *       "date": "2025-09-28",
     *       "member_id": 123,
     *       "check_in": "09:01:23",
     *       "check_out": "18:45:10",
     *       "work_hour": "09:43:47",
     *       "partial": false
     *     }
     *   ]
     * }
     */
    public function dailyReport(Request $request)
    {
        // 1) Validate inputs
        $request->validate([
            'mobile_no' => ['required','regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'from'      => ['nullable','date_format:Y-m-d'],
            'to'        => ['nullable','date_format:Y-m-d'],
        ]);

        // 2) Resolve member by mobile
        $mobile = preg_replace('/^\+?88/', '', (string) $request->input('mobile_no'));

        $member = DB::table('members')->select('id')->where('mobile_no', $mobile)->first();
        if (!$member) {
            return response()->json([
                'status'  => false,
                'message' => 'MEMBER_NOT_FOUND',
            ], 404);
        }
        $memberId = (int) $member->id;

        // 3) Date range (default: today in Asia/Dhaka)
        $tz = 'Asia/Dhaka';
        $today = Carbon::now($tz)->toDateString();
        $from = $request->input('from', $today);
        $to   = $request->input('to',   $today);

        // 4) Fetch attendance rows (one per day per schema)
        $rows = DB::table('attendance')
            ->select(['attendance_date', 'member_id', 'in_time', 'out_time'])
            ->where('member_id', $memberId)
            ->whereBetween('attendance_date', [$from, $to])
            ->orderBy('attendance_date', 'asc')
            ->get();

        // 5) Build output with work_hour (HH:MM:SS)
        $now = Carbon::now($tz);
        $data = [];

        foreach ($rows as $r) {
            $dateStr = $r->attendance_date;
            $inTime  = $r->in_time ?? null;
            $outTime = $r->out_time ?? null;

            $checkInDT  = $inTime  ? Carbon::createFromFormat('Y-m-d H:i:s', "$dateStr $inTime", $tz) : null;
            $checkOutDT = $outTime ? Carbon::createFromFormat('Y-m-d H:i:s', "$dateStr $outTime", $tz) : null;

            $partial = false;
            if ($checkInDT && $checkOutDT) {
                $seconds = $checkInDT->diffInSeconds($checkOutDT);
            } elseif ($checkInDT) {
                $seconds = $checkInDT->diffInSeconds($now);
                $partial = true;
            } else {
                $seconds = 0;
            }

            $workHour = sprintf(
                '%02d:%02d:%02d',
                intdiv($seconds, 3600),
                intdiv($seconds % 3600, 60),
                $seconds % 60
            );

            $data[] = [
                'date'       => $dateStr,
                'member_id'  => (int) $r->member_id,
                'check_in'   => $inTime,
                'check_out'  => $outTime,
                'work_hour'  => $workHour,
                'partial'    => $partial,
            ];
        }

        return response()->json([
            'status' => true,
            'data'   => $data,
        ], 200);
    }
}

