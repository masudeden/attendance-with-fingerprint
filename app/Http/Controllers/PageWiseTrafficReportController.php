<?php

namespace App\Http\Controllers;

use Validator;
use App\Service;
use Session;
use Redirect;
use Helper;
use Illuminate\Http\Request;
use App\User;
use App\Models\BrowsingHistory;
use App\Models\Rank;
use App\UserCategory;
use Auth;
use DB;
use PDF;

class PageWiseTrafficReportController extends Controller
{

    private $controller = 'PageWiseTrafficReport';

    public function index(Request $request)
    {

        $finalArr = $pageDecodeArr = $pageArr = $userWisePageArr = $userWisePageVisitArr = $userWisePageCountArr = [];
        if ($request->generate == 'true') {
            //get data for graphic
            //get page wise total view
            $totalPagesArr = BrowsingHistory::where('browsing_history.login_at', '>=', $request->from_date . ' 00:00:00')
                ->where('browsing_history.login_at', '<=', $request->to_date . ' 23:59:59')->get();

            if (!empty($totalPagesArr)) {
                foreach ($totalPagesArr as $val) {
                    $pageDecodeArr[$val->user_id][] = json_decode($val->pages, true);
                }
            }
            if (!empty($pageDecodeArr)) {
                foreach ($pageDecodeArr as $userId => $totalPage) {
                    foreach ($totalPage as $key) {
                        if (isset($key['pages'])) {
                            $userWisePageArr[$userId][] = $key['pages'];
                        }
                    }
                }
            }

            if (!empty($userWisePageArr)) {
                foreach ($userWisePageArr as $userId => $totalPage) {
                    $i = 1;
                    if (!empty($totalPage)) {
                        foreach ($totalPage as $item) {
                            if (!empty($item)) {
                                foreach ($item as $data) {
                                    $userWisePageVisitArr[$userId][$i] = $data;
                                    $i++;
                                }
                            }
                        }
                    }
                }
            }

            if (!empty($userWisePageVisitArr)) {
                foreach ($userWisePageVisitArr as $userId => $pageArr) {
                    foreach ($pageArr as $page) {
                        $userWisePageCountArr[] = $page;
                    }
                }
                $finalArr = array_count_values($userWisePageCountArr);

                arsort($finalArr, SORT_NUMERIC);;
            }
        }
        //end get page wise total view

        $rankCode = Rank::select('name')->where('id', Auth::user()->rank_id)->first();

        if ($request->view == 'print') {
            return view('trafficReport.pageWiseTraffic.print.index')->with(compact('request', 'finalArr', 'rankCode'));
        } elseif ($request->view == 'pdf') {
            $pdf = PDF::loadView('trafficReport.pageWiseTraffic.print.index', compact('request', 'finalArr', 'rankCode'))
                ->setPaper('a4', 'landscape')
                ->setOptions(['defaultFont' => 'sans-serif', 'isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
            return $pdf->download('Page_Wise_Traffic.pdf');
        } else {
            return view('trafficReport.pageWiseTraffic.index')->with(compact('request', 'finalArr'));
        }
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
            return redirect('page-wise-traffic-report?from_date=' . $request->from_date . '&to_date=' . $request->to_date)
                ->withInput()
                ->withErrors($validator);
        }
        return redirect('page-wise-traffic-report?generate=true&from_date=' . $request->from_date . '&to_date=' . $request->to_date);
    }
}
