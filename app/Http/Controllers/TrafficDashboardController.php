<?php

namespace App\Http\Controllers;
use Validator;
use Session;
use Redirect;
use Helper;
use Illuminate\Http\Request;
use App\Models\BrowsingHistory;
use Auth;
use DB;
use PDF;

class TrafficDashboardController extends Controller
{

    private $controller = 'TrafficDashboardController';

    public function index(Request $request)
    {

        //total Traffic
        $colorArr = [
            1 => '#FF6600', 2 => '#B0DE09', 3 => '#FCD202', 4 => '#0D52D1', 5 => '#754DEB', 6 => '#04D215', 7 => '#0D8ECF', 8 => '#F8FF01', 9 => '#2A0CD0', 10 => '#8A0CCF', 11 => '#CD0D74', 12 => '#FF9E01', 13 => '#DDDDDD', 14 => '#33333', 15 => '#8E44AD',
            16 => '#C8D046', 17 => '#C49F47', 18 => '#E35B5A', 19 => '#FF6600', 20 => '#B0DE09', 21 => '#FCD202', 22 => '#0D52D1', 23 => '#754DEB', 24 => '#04D215', 25 => '#0D8ECF', 26 => '#F8FF01', 27 => '#2A0CD0', 28 => '#8A0CCF', 29 => '#CD0D74', 30 => '#FF9E01', 31 => '#DDDDDD', 32 => '#33333', 33 => '#8E44AD',
            34 => '#C8D046', 35 => '#C49F47', 36 => '#E35B5A', 37 => '#FF6600', 38 => '#B0DE09', 39 => '#FCD202', 40 => '#0D52D1', 41 => '#754DEB', 42 => '#04D215', 43 => '#0D8ECF', 44 => '#F8FF01', 45 => '#2A0CD0', 46 => '#8A0CCF', 47 => '#CD0D74', 48 => '#FF9E01', 49 => '#DDDDDD', 50 => '#33333', 51 => '#8E44AD',
            52 => '#C8D046', 53 => '#C49F47', 54 => '#E35B5A', 55 => '#FF6600', 56 => '#B0DE09', 58 => '#FCD202', 59 => '#0D52D1', 60 => '#754DEB', 61 => '#04D215', 62 => '#0D8ECF', 63 => '#F8FF01', 64 => '#2A0CD0', 65 => '#8A0CCF', 66 => '#CD0D74', 67 => '#FF9E01', 68 => '#DDDDDD', 69 => '#33333', 70 => '#8E44AD',
            71 => '#C8D046', 72 => '#C49F47', 73 => '#E35B5A',
            74 => '#FF6600', 75 => '#B0DE09', 76 => '#FCD202', 77 => '#0D52D1', 78 => '#754DEB', 79 => '#04D215', 80 => '#0D8ECF', 81 => '#F8FF01', 82 => '#2A0CD0', 83 => '#8A0CCF', 84 => '#CD0D74', 85 => '#FF9E01', 86 => '#DDDDDD', 87 => '#33333', 88 => '#8E44AD',
            89 => '#C8D046', 90 => '#C49F47', 91 => '#E35B5A', 92 => '#FF6600', 93 => '#B0DE09', 94 => '#FCD202', 95 => '#0D52D1', 96 => '#754DEB', 97 => '#04D215', 98 => '#0D8ECF', 99 => '#F8FF01', 100 => '#2A0CD0'
        ];

        //get number of total visit last month

        $lastMonthDate = date('Y-m-d', strtotime('-29 days')); //get 30 days ago date
        $currentDate = date('Y-m-d'); //get current date

        $dateWiseCountDataArr = BrowsingHistory::where(DB::raw('substr(browsing_history.login_at, 1, 10)'), '>=', $lastMonthDate)
            ->where(DB::raw('substr(browsing_history.login_at, 1, 10)'), '<=', $currentDate)
            ->select(DB::raw('substr(browsing_history.login_at, 1, 10) as date, count(substr(browsing_history.login_at, 1, 10)) as total'))
            ->groupBy(DB::raw('substr(browsing_history.login_at, 1, 10)'))
            ->get();

        $dateWiseLogCountArr = [];
        if (!empty($dateWiseCountDataArr)) {
            foreach ($dateWiseCountDataArr as $item) {
                $dateWiseLogCountArr[$item->date] = $item->total;
            }
        }

        //make an date array
        $dateArr = [];
        $startDate = $lastMonthDate;
        $endDate = $currentDate;
        while (strtotime($startDate) <= strtotime($endDate)) {
            if (array_key_exists($startDate, $dateWiseLogCountArr)) {
                $dateArr[$startDate] = $dateWiseLogCountArr[$startDate];
            } else {
                $dateArr[$startDate] = 0;
            }
            $startDate = date("Y-m-d", strtotime("+1 days", strtotime($startDate)));
        }
        //get number of total visit last month

        //get top 10 page visit
        $totalPagesArr = BrowsingHistory::get();
        $pageDecodeArr = $pageArr = [];
        if (!empty($totalPagesArr)) {
            foreach ($totalPagesArr as $val) {
                $pageDecodeArr[$val->user_id][] = json_decode($val->pages, true);
            }
        }
        $userWisePageArr = [];
        if (!empty($pageDecodeArr)) {
            foreach ($pageDecodeArr as $userId => $totalPage) {
                if (!empty($totalPage)) {
                    foreach ($totalPage as $key) {
                        if (isset($key['pages'])) {
                            $userWisePageArr[$userId][] = $key['pages'];
                        }
                    }
                }
            }
        }

        $userWisePageVisitArr = [];
        if (!empty($userWisePageArr) && is_array($userWisePageArr)) {
            foreach ($userWisePageArr as $userId => $totalPage) {
                $i = 1;
                foreach ($totalPage as $item) {
                    if (!empty($item) && is_array($item)) {
                        foreach ($item as $index => $data) {
                            $userWisePageVisitArr[$userId][$i] = $data;
                            $i++;
                        }
                    }
                }
            }
        }

        $userWisePageCountArr = $finalArr = $color = [];
        if (!empty($userWisePageVisitArr)) {
            foreach ($userWisePageVisitArr as $userId => $pageArr) {
                foreach ($pageArr as $page) {
                    $userWisePageCountArr[] = $page;
                }
            }
            $finalArr = array_count_values($userWisePageCountArr);
            arsort($finalArr, SORT_NUMERIC);
        }

        if (!empty($finalArr)) {
            foreach ($finalArr as $page => $total) {
                $color[$page] = isset($colorArr[$total]) ? $colorArr[$total] : '#FF0F00';
            }
        }
        //end get top 10 page visit
        // Break
        //get top 10 active user
        $activeUserArr = BrowsingHistory::join('users', 'users.id', '=', 'browsing_history.user_id')
            ->leftjoin('ranks', 'ranks.id', '=', 'users.rank_id')
            ->leftjoin('user_groups', 'user_groups.id', '=', 'users.user_group_id')
            ->select(
                'browsing_history.*',
                'users.full_name',
                'ranks.code as rank',
                'user_groups.name as user_group',
                'users.id as user_id'
            )
            ->get();
        $activeUserList = [];
        if (!empty($activeUserArr)) {
            foreach ($activeUserArr as $key => $userVal) {
                $activeUserList[$userVal->user_id] = ($userVal->rank ?? '') . ' ' . $userVal->full_name . ' (' .$userVal->user_group.')';
            }
        }

        $activeUserCountArr = [];
        if (!empty($userWisePageVisitArr)) {
            foreach ($userWisePageVisitArr as $visitUserId => $values) {
                $activeUserCountArr[$visitUserId] = count($values);
                arsort($activeUserCountArr, SORT_NUMERIC);
            }
        }

        //Counting for Total Summary on Traffic Dashboard
        //Todays total Visitor
        $toDaysTotalVisitorArr = BrowsingHistory::where('login_at', '>=', ($currentDate . ' 00:00:00'))
            ->where('login_at', '<=', ($currentDate . ' 23:59:59'))
            ->select(DB::raw('count(browsing_history.id) as total'))
            ->first();

        //YesterDay Total Visitor
        $yesterDay = date('Y-m-d', strtotime('-1 days')); //get 1 days ago date
        $yesterDayTotalVisitorArr = BrowsingHistory::where('login_at', '>=', ($yesterDay . ' 00:00:00'))
            ->where('login_at', '<=', ($yesterDay . ' 23:59:59'))
            ->select(DB::raw('count(browsing_history.id) as total'))
            ->first();

        //Weekly Total Visitor
        $weeklyDate = date('Y-m-d', strtotime('-6 days')); //get 1 days ago date
        $weeklyTotalVisitorArr = BrowsingHistory::where(DB::raw('substr(browsing_history.login_at, 1, 10)'), '>=', $weeklyDate)
            ->where(DB::raw('substr(browsing_history.login_at, 1, 10)'), '<=', $currentDate)
            ->select(DB::raw('count(browsing_history.id) as total'))
            ->first();

        //Monthly Total Visitor
        $monthlyTotalVisitorArr = BrowsingHistory::where(DB::raw('substr(browsing_history.login_at, 1, 10)'), '>=', $lastMonthDate)
            ->where(DB::raw('substr(browsing_history.login_at, 1, 10)'), '<=', $currentDate)
            ->select(DB::raw('count(browsing_history.id) as total'))
            ->first();

        //Count Total Visitor
        $totalVisitorDataArr = BrowsingHistory::select(DB::raw('count(browsing_history.id) as total'))
            ->first();

        return view('trafficDashboard.index')->with(compact(
            'request',
            'finalArr',
            'color',
            'activeUserCountArr',
            'activeUserList',
            'dateArr',
            'toDaysTotalVisitorArr',
            'yesterDayTotalVisitorArr',
            'weeklyTotalVisitorArr',
            'monthlyTotalVisitorArr',
            'totalVisitorDataArr'
        ));
    }
}
