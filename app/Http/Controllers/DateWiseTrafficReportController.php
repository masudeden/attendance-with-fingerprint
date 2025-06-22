<?php

namespace App\Http\Controllers;

use App\Models\BrowsingHistory;
use App\Models\LogHistory;
use App\Models\Rank;
use App\Models\User;
use Auth;
use DB;
use Illuminate\Http\Request;
use PDF;
use Redirect;
use Validator;

class DateWiseTrafficReportController extends Controller
{

    private $controller = 'DateWiseTrafficReport';

    public function index(Request $request)
    {

        $dateWiseLogCountArr = $dateArr = $targetArr = $userWiseDataList = [];

        if ($request->generate == 'true') {
            //data for graphical mode

            //get number of total visit
            $dateWiseCountDataArr = BrowsingHistory::where(DB::raw('substr(browsing_history.login_at, 1, 10)'), '>=', $request->from_date)
                ->where(DB::raw('substr(browsing_history.login_at, 1, 10)'), '<=', $request->to_date)
                ->select(DB::raw('substr(browsing_history.login_at, 1, 10) as date, count(substr(browsing_history.login_at, 1, 10)) as total'))
                ->groupBy(DB::raw('substr(browsing_history.login_at, 1, 10)'))
                // ->orderBy('login_at', 'desc')
                ->get();

            if (!empty($dateWiseCountDataArr)) {
                foreach ($dateWiseCountDataArr as $item) {
                    $dateWiseLogCountArr[$item->date] = $item->total;
                }
            }
            //make an date array

            $startDate = $request->from_date;
            $endDate = $request->to_date;
            while (strtotime($startDate) <= strtotime($endDate)) {
                if (array_key_exists($startDate, $dateWiseLogCountArr)) {
                    $dateArr[$startDate] = $dateWiseLogCountArr[$startDate];
                } else {
                    $dateArr[$startDate] = 0;
                }
                $startDate = date("Y-m-d", strtotime("+1 days", strtotime($startDate)));
            }
        }

        $rankCode = Rank::select('code')->where('id', Auth::user()->rank_id)->first();

        if ($request->view == 'print') {
            return view('trafficReport.dateWiseTraffic.print.index')->with(compact(
                'request',
                'dateWiseLogCountArr',
                'targetArr',
                'userWiseDataList',
                'rankCode'
            ));
        } elseif ($request->view == 'pdf') {
            $pdf = PDF::loadView('trafficReport.dateWiseTraffic.print.index', compact(
                'request',
                'dateWiseLogCountArr',
                'targetArr',
                'userWiseDataList',
                'rankCode'
            ))
                ->setPaper('a4', 'landscape')
                ->setOptions(['defaultFont' => 'sans-serif', 'isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
            return $pdf->download('Date_Wise_Traffic.pdf');
        } else {
            return view('trafficReport.dateWiseTraffic.index')->with(compact('request', 'dateWiseLogCountArr', 'dateArr'));
        }
    }

    public function getUniqueVisitDetails(Request $request)
    {

        //get visit details
        $browserOsArr = $logForBrowserOsArr = [];
        $logDataArr = BrowsingHistory::where(DB::raw('substr(browsing_history.login_at, 1, 10)'), $request->date)
            ->get();
        $logForBrowserOsArr = LogHistory::where(DB::raw('substr(login_date, 1, 10)'), $request->date)->get();
        if (!empty($logForBrowserOsArr)) {
            foreach ($logForBrowserOsArr as $data) {
                if (!empty($data->login_info)) {
                    foreach (json_decode($data->login_info) as $value) {
                        $browserOsArr[$data->user_id]['operating_system'] = $value->operating_system ?? '';
                        $browserOsArr[$data->user_id]['browser'] = $value->browser ?? '';
                    }
                }
            }
        }

        $targetArr = $broesweIconArr = $platformIconArr = $deviceIconArr = $userArr = [];

        $userList = User::leftJoin('ranks', 'ranks.id', '=', 'users.rank_id')
            ->where('users.status', '1')
            ->select(DB::raw("CONCAT(COALESCE(ranks.code, ''), ' ', users.full_name) AS name"), 'users.id')
            ->pluck('name', 'users.id')
            ->toArray();

        $i = 1;
        if (!empty($logDataArr)) {
            foreach ($logDataArr as $item) {
                $targetArr[$i]['id'] = $item->id;
                $targetArr[$i]['user_id'] = $item->user_id;
                $targetArr[$i]['ip'] = $item->login_ip;
                $targetArr[$i]['login'] = $item->login_at;
                $targetArr[$i]['logout'] = $item->logout_at;
                $targetArr[$i]['duration'] = $item->duration;
                $targetArr[$i]['pageArr'] = json_decode($item->pages, true);
                $targetArr[$i]['infoArr'] = json_decode($item->info, true);
                // $browseArr[$i]['infoArr'] = json_decode($item->info, true); //used for make icon array
                $i++;
            }
        }

        if (!empty($browseArr)) {
            foreach ($browseArr as $item) {
                //browser icon array
                if (in_array($item['infoArr']['browser'], [
                    'Chrome ' . $item['infoArr']['browser_version'],
                    'Firefox ' . $item['infoArr']['browser_version'],
                    'Internet Explorer ' . $item['infoArr']['browser_version'],
                    'Chrome Mobile ' . $item['infoArr']['browser_version']
                ], true)) {
                    if ($item['infoArr']['browser'] == 'Chrome ' . $item['infoArr']['browser_version']) {
                        $broesweIconArr[$item['infoArr']['browser']] = 'chrome.png';
                    }
                    if ($item['infoArr']['browser'] == 'Firefox ' . $item['infoArr']['browser_version']) {
                        $broesweIconArr[$item['infoArr']['browser']] = 'firefox.png';
                    }
                    if ($item['infoArr']['browser'] == 'Internet Explorer ' . $item['infoArr']['browser_version']) {
                        $broesweIconArr[$item['infoArr']['browser']] = 'internet-explorer.png';
                    }
                    if ($item['infoArr']['browser'] == 'Chrome Mobile ' . $item['infoArr']['browser_version']) {
                        $broesweIconArr[$item['infoArr']['browser']] = 'chrome-mobile.png';
                    }
                } else {
                    $broesweIconArr[$item['infoArr']['browser']] = 'default_browser.png';
                }

                //OS icon array
                if (in_array($item['infoArr']['platform_family'], ['Windows', 'Mac', 'Linux', 'Android'], true)) {
                    if ($item['infoArr']['platform_family'] == 'Windows') {
                        $platformIconArr[$item['infoArr']['platform_family']] = 'windows.png';
                    }
                    if ($item['infoArr']['platform_family'] == 'Mac') {
                        $platformIconArr[$item['infoArr']['platform_family']] = 'mac.png';
                    }
                    if ($item['infoArr']['platform_family'] == 'Linux') {
                        $platformIconArr[$item['infoArr']['platform_family']] = 'linux.png';
                    }
                    if ($item['infoArr']['platform_family'] == 'Android') {
                        $platformIconArr[$item['infoArr']['platform_family']] = 'android.png';
                    }
                } else {
                    $platformIconArr[$item['infoArr']['platform_family']] = 'default_browser.png';
                }

                //Device icon array
                if (in_array($item['infoArr']['device'], ['Desktop', 'Tablet', 'Mobile'], true)) {
                    if ($item['infoArr']['device'] == 'Desktop') {
                        $deviceIconArr[$item['infoArr']['device']] = 'desktop.png';
                    }
                    if ($item['infoArr']['device'] == 'Tablet') {
                        $deviceIconArr[$item['infoArr']['device']] = 'tablet.png';
                    }
                    if ($item['infoArr']['device'] == 'Mobile') {
                        $deviceIconArr[$item['infoArr']['device']] = 'mobile.png';
                    }
                } else {
                    $deviceIconArr[$item['infoArr']['device']] = 'default_browser.png';
                }
            }
        }

        $view = view('trafficReport.dateWiseTraffic.showUniqueVisitDetails', compact(
            'targetArr',
            'broesweIconArr',
            'platformIconArr',
            'deviceIconArr',
            'userList',
            'browserOsArr'
        ))->render();
        return response()->json(['html' => $view]);
    }

    public function getMorePage(Request $request)
    {

        //get visit details
        $logInfo = BrowsingHistory::find($request->log_history_id);
        $pageArr = json_decode($logInfo->pages);

        $view = view('trafficReport.dateWiseTraffic.showMorePages', compact('pageArr'))->render();
        return response()->json(['html' => $view]);
    }

    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'from_date' => 'required',
            'to_date' => 'required|after_or_equal:from_date',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('date-wise-traffic-report?from_date=' . $request->from_date . '&to_date=' . $request->to_date)
                ->withInput()
                ->withErrors($validator);
        }
        return redirect('date-wise-traffic-report?generate=true&from_date=' . $request->from_date . '&to_date=' . $request->to_date);
    }
}
