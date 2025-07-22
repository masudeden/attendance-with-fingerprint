<?php

use App\Models\Content;
use App\Models\LogHistory;
use App\Models\MemberGroupPermission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Jenssegers\Agent\Agent;

class Helper
{

    public static function queryPageStr($qpArr)
    {
        //link for same page after query
        $qpStr = '';
        if (!empty($qpArr)) {
            $qpStr .= '?';
            foreach ($qpArr as $key => $value) {
                if ($value != '') {
                    $qpStr .= $key . '=' . $value . '&';
                }
            }
            $qpStr = trim($qpStr, '&');
            return $qpStr;
        }
    }

    public static function formatDate($dateTime = '0000-00-00 00:00:00')
    {
        $formatDate = !empty($dateTime) ? date('d F Y', strtotime($dateTime)) : '';
        return $formatDate;
    }

    public static function formatDateShortMonth($dateTime = '0000-00-00 00:00:00')
    {
        $formatDate = !empty($dateTime) ? date('d M Y', strtotime($dateTime)) : '';
        return $formatDate;
    }
    public static function numberFormatCount($num = 0)
    {
        $num = (int) $num;

        $numStr = (string)$num;
        $lastThree = substr($numStr, -3);
        $restUnits = substr($numStr, 0, -3);

        if ($restUnits != '') {
            $restUnits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $restUnits);
            return $restUnits . ',' . $lastThree;
        }
        // Output: 98,76,543
        return $lastThree;
    }
    public static function numberFormat($num = 0)
    {
        return number_format($num, 2, '.', ',');
    }

    public static function printDate($date = '0000-00-00')
    {

        return date('F jS, Y', strtotime($date));
    }

    public static function numberFormatDigit2($num = 0)
    {
        if (empty($num)) {
            $num = 0;
        }
        return number_format($num, 2, '.', '');
    }

    public static function numberFormat2Digit($num = 0)
    {
        if (empty($num)) {
            $num = 0;
        }
        return number_format($num, 2, '.', ',');
    }

    public static function printDateTime($dateTime = '0000-00-00 00:00:00')
    {

        return date('F jS, Y h:i A', strtotime($dateTime));
    }

    public static function formatDateTimeForPost($dateTime = '0000-00-00 00:00:00')
    {

        return date('  h:i A, j F  Y', strtotime($dateTime));
    }

    public static function dateTimeFormat($dateTime = '0000-00-00 00:00:00')
    {

        return date('j F Y h:i A', strtotime($dateTime));
    }

    public static function positionFormat($number = 0)
    {
        $ends = array('th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th');
        if ((($number % 100) >= 11) && (($number % 100) <= 13)) {
            return $number . '<sup>th</sup>';
        } else {
            return $number . '<sup>' . $ends[$number % 10] . '</sup>';
        }
    }

    public static function dateFormatConvert($date = '0000-00-00')
    {
        return date('Y-m-d', strtotime($date));
    }

    public static function getOrderList($model = null, $operation = null, $parentId = null, $parentName = null)
    {

        /*
         * Operation :: 1 = Create, 2= Edit
         */
        $namespacedModel = '\\App\\Models\\' . $model;
        $targetArr = $namespacedModel::select(array(DB::raw('COUNT(id) as total')));

        if (!empty($parentId)) {
            $targetArr = $targetArr->where($parentName, $parentId);
        }
        $targetArr = $targetArr->first();
        $count = $targetArr->total;

        //in case of Create, always Increment the number of element in order
        //to accomodate new Data
        if ($operation == '1') {
            $count++;
        }
        return array_combine(range(1, $count), range(1, $count));
    }

    public static function getLastOrder($model = null, $operation = null, $parentId = null, $parentName = null)
    {

        /*
         * Operation :: 1 = Create, 2= Edit
         */
        $namespacedModel = '\\App\\Models\\' . $model;
        $targetArr = $namespacedModel::select(array(DB::raw('COUNT(id) as total')));
        if (!empty($parentId)) {
            $targetArr = $targetArr->where($parentName, $parentId);
        }
        $targetArr = $targetArr->first();

        $count = $targetArr->total;

        //in case of Create, always Increment the number of element in order
        //to accomodate new Data
        if ($operation == '1') {
            $count++;
        }

        return $count;
    }

    //function for Insert order
    public static function insertOrder($model = null, $order = null, $id = null, $parentId = null, $parentName = null)
    {
        $namespacedModel = '\\App\\Models\\' . $model;
        $namespacedModel::where('id', $id)->update(['order' => $order]);
        $target = $namespacedModel::where('id', '!=', $id)->where('order', '>=', $order);
        if (!empty($parentId)) {
            $target = $target->where($parentName, $parentId);
        }
        $target = $target->update(['order' => DB::raw('`order`+ 1')]);
    }



    // function for Update Order
    public static function updateOrder($model = null, $newOrder = null, $id = null, $presentOrder = null, $parentId = null, $parentName = null)
    {
        $namespacedModel = '\\App\\Models\\' . $model;
        $namespacedModel::where('id', $id)->update(['order' => $newOrder]);

        //condition for order range
        $target = $namespacedModel::where('id', '!=', $id);
        if (!empty($parentId)) {
            $target = $target->where($parentName, $parentId);
        }

        if ($presentOrder < $newOrder) {
            //$namespacedModel::where('id', '!=', $id)->where('order', '>=', $presentOrder)->where('order', '<=', $newOrder)->update(['order' => DB::raw('`order`- 1')]);
            $target = $target->where('order', '>=', $presentOrder)->where('order', '<=', $newOrder)->update(['order' => DB::raw('`order`- 1')]);
        } else {
            $target = $target->where('order', '>=', $newOrder)->where('order', '<=', $presentOrder)->update(['order' => DB::raw('`order`+ 1')]);
        }
    }

    public static function deleteOrder($model = null, $order = null, $parentId = null, $parentName = null)
    {
        $namespacedModel = '\\App\\Models\\' . $model;
        $target = $namespacedModel::where('order', '>=', $order);
        if (!empty($parentId)) {
            $target = $target->where($parentName, $parentId);
        }

        $target = $target->update(['order' => DB::raw('`order`- 1')]);
    }



    public static function limitTextWords($content = false, $limit = false, $url = false)
    {
        $stripTags = true;
        $ellipsis = true;
        if ($content && $limit) {
            $content = ($stripTags ? strip_tags($content) : $content);
            $content = explode(' ', $content, $limit + 1);
            if ($limit > sizeof($content)) {
                $ellipsis = false;
            }
            if ($ellipsis) {
                array_pop($content);
                if ($url) {
                    $url = $url;
                } else {
                    $url = '#';
                }
                array_push($content, '<span class="rm">...<a type="button" href="' . $url . '" class="read-more"> read more</a></span>');
            }
            $content = implode(' ', $content);
        }
        return $content;
    }

    public static function limitTextWordsExperimental($content = false, $limit = false)
    {
        $stripTags = true;
        $ellipsis = true;
        if ($content && $limit) {
            $content = ($stripTags ? strip_tags($content) : $content);
            $content = explode(' ', $content, $limit + 1);
            if ($limit > sizeof($content)) {
                $ellipsis = false;
            }
            if ($ellipsis) {
                array_pop($content);
            }
            $content = implode(' ', $content);
            rtrim($content);
            $content = $content . '<span class="rm">...</span>';
        }
        return $content;
    }


    public static function limitTextCharsWithURL($content = false, $limit = false, $url = false)
    {
        $stripTags = true;
        $ellipsis = true;
        if ($content && $limit) {
            if ($url) {
                $url = $url;
            } else {
                $url = '#';
            }
            $content  = ($stripTags ? strip_tags($content) : $content);
            $contentLength = strlen($content);
            $ellipsis = ($contentLength > $limit ? '<a href="' . $url . '">read More</a>' : '');
            $content  = mb_strimwidth($content, 0, $limit, "...");
            $content = $content . $ellipsis;
        }
        return $content;
    }

    public static function limitTextChars($content = false, $limit = false)
    {
        $stripTags = true;

        if ($content && $limit) {
            $content  = ($stripTags ? strip_tags($content) : $content);
            $contentLength = strlen($content);

            $content  = mb_strimwidth($content, 0, $limit, "...");
        }
        return $content;
    }


    public static function nextPost($table, $order, $catId)
    {
        $next = DB::table($table)->where('order', '<', $order)->where('category_id', $catId)->where('status', 1)->orderBy('order', 'DESC')->first();

        return $next;
    }

    public static function prevPost($table, $order, $catId)
    {
        $next = DB::table($table)->where('order', '>', $order)->where('category_id', $catId)->where('status', 1)->orderBy('order', 'ASC')->first();

        return $next;
    }

    public static function salaryTypes()
    {
        $salary_types = [
            '1' => 'Per Month',
            '2' => 'Per Day',
            '3' => 'Per Year'
        ];
        return $salary_types;
    }
    public static function trimString($string)
    {
        $stripTags = true;
        $content = ($stripTags ? strip_tags($string) : $string);
        $dot = strlen($content) > 20 ? '...' : '';
        $returnString = mb_strimwidth($content, 0, 20) . $dot;
        return $returnString;
    }

    public static function statusList()
    {
        return ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')];
    }

    public static function numberToOrdinal($number = null)
    {
        $ends = array('th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th');
        if (!empty($number)) {
            if ((($number % 100) >= 11) && (($number % 100) <= 13)) {
                return $number . 'th';
            } else {
                return $number . $ends[$number % 10];
            }
        } else {
            return '';
        }
    }

    public static function formatDateTimeForHomeNews($dateTime = '00:00:00')
    {

        return date('  F j, Y', strtotime($dateTime));
    }

    public static function contentFromsDownload($request)
    {

        $file = Content::findOrFail($request->id);

        return Response::download($file->upload_file, $file->upload_original);
    }

    public static function getGenderList($id = null)
    {
        $genderList = [
            '1' => __('english.MALE'),
            '2' => __('english.FEMALE'),
            // '3' => __('english.OTHER'),
        ];

        if (!empty($id)) {
            return $genderList[$id];
        } else {
            return $genderList;
        }
    }

    public static function getBloodGroup($id = null)
    {
        $bloodGroupList = [
            '1' => __('english.B_POS'),
            '2' => __('english.A_POS'),
            '3' => __('english.A_NEG'),
            '4' => __('english.B_NEG'),
            '5' => __('english.O_POS'),
            '6' => __('english.O_NEG'),
            '7' => __('english.AB_POS'),
            '8' => __('english.AB_NEG'),
            '9' => __('english.N_A'),
        ];

        if (!empty($id)) {
            return $bloodGroupList[$id];
        } else {
            return $bloodGroupList;
        }
    }

    public static function getMaritalStatus($id = null)
    {
        $statusArr = ['1' => __('english.MARRIED'), '2' => __('english.UNMARRIED'), '3' => __('english.DIVORCED'), '4' => __('english.WIDOW')];

        if (!empty($id)) {
            return $statusArr[$id];
        } else {
            return $statusArr;
        }
    }
    public static function platoonTypeArr($id = null)
    {
        $platoonTypeList = [
            '1' => __('english.MALE'),
            '2' => __('english.FEMALE'),
            '3' => __('english.COMBINED'),
        ];

        if (!empty($id)) {
            return $platoonTypeList[$id];
        } else {
            return $platoonTypeList;
        }
    }

    public static function load_svg($path)
    {
        $fullPath = public_path($path);
        if (file_exists($fullPath)) {
            return file_get_contents($fullPath);
        }
        return '<span style="color:#fff" class="svg-not-found">SVG not Found!</span>';
    }

    public static function pourashavaTypeArr($id = null)
    {
        $pourashavaTypeList = [
            '1' => __('english.DISTRICT_POURASHAVA'),
            '2' => __('english.UPAZILA_POURASHAVA'),
        ];

        if (!empty($id)) {
            return $pourashavaTypeList[$id];
        } else {
            return $pourashavaTypeList;
        }
    }
    public static function trainingTypeArr($id = null)
    {
        $trainingTypeList = [
            '1' => __('english.BASIC'),
            '2' => __('english.PROFESSIONAL'),
        ];

        if (!empty($id)) {
            return $trainingTypeList[$id];
        } else {
            return $trainingTypeList;
        }
    }
    public static function addressTypeList($id = null)
    {
        $addressTypeList = [
            '1' => __('english.GENERIC'),
            '2' => __('english.CITY_CORPORATION'),
            '3' => __('english.POURASHAVA'),
        ];

        if (!empty($id)) {
            return $addressTypeList[$id];
        } else {
            return $addressTypeList;
        }
    }
    public static function upazilaTypeArr($id = null)
    {
        $upazilaTypeList = [
            '1' => __('english.THANA'),
            '2' => __('english.SADAR_THANA'),
            '3' => __('english.UPAZILLA'),
        ];

        if (!empty($id)) {
            return $upazilaTypeList[$id];
        } else {
            return $upazilaTypeList;
        }
    }
    public static function memberTrainTypeArr($id = null)
    {
        $memberTraintypeList = [
            '1' => __('english.TRAINED'),
            '2' => __('english.UNTRAINED'),
        ];

        if (!empty($id)) {
            return $memberTraintypeList[$id];
        } else {
            return $memberTraintypeList;
        }
    }
    public static function memberEliminationCriteriaArr($id = null)
    {
        $memberEliminationCriteriaList = [
            '1' => __('english.DEATH'),
            '2' => __('english.PHYSICAL_DISABILITY'),
            '3' => __('english.SEVERE_SICKNESS'),
            '4' => __('english.OTHERS'),
        ];

        if (!empty($id)) {
            return $memberEliminationCriteriaList[$id];
        } else {
            return $memberEliminationCriteriaList;
        }
    }

    public static function formatDateFull($dateTime = '0000-00-00 00:00:00')
    {
        //14 November, 2024
        $formatDate = !empty($dateTime) ? date('d F, Y', strtotime($dateTime)) : '';
        return $formatDate;
    }

    // Ansar Designation type 1
    public static function upazilaMemberType($id = null)
    {
        $upazilaMemberType = [
            '1' => __('english.COY_COMD'),
            '2' => __('english.ASST_COY_COMD'),
            '3' => __('english.UPAZILLA_PLATOON_COMD'),
            '4' => __('english.UPAZILLA_ASST_PLATOON_COMD'),
            '5' => __('english.ANSAR_MEMBER'),
        ];

        if (!empty($id)) {
            return $upazilaMemberType[$id];
        } else {
            return $upazilaMemberType;
        }
    }

    // Ansar Designation type 2
    public static function unionMemberType($id = null)
    {
        $unionMemberType = [
            '1' => __('english.UNION_ANSAR_PLATOON_COMMANDER'),
            '2' => __('english.UNION_ANSAR_ASST_PLATOON_COMMANDER'),
            '3' => __('english.UNION_LEADER_MALE'),
            '4' => __('english.ASST_UNION_LEADER_MALE'),
            '5' => __('english.UNION_LEADER_FEMALE'),
            '6' => __('english.ASST_UNION_LEADER_FEMALE'),
            '7' => __('english.PLATOON_MEMBER'),
        ];

        if (!empty($id)) {
            return $unionMemberType[$id];
        } else {
            return $unionMemberType;
        }
    }

    // Ansar Designation type 3
    public static function wardMemberType($id = null)
    {
        $wardMemberType = [
            '1' => __('english.WARD_PLATOON_LEADER'),
            '2' => __('english.ASST_WARD_PLATOON_LEADER'),
            '3' => __('english.WARD_LEADER_MALE'),
            '4' => __('english.ASST_WARD_LEADER_MALE'),
            '5' => __('english.WARD_LEADER_FEMALE'),
            '6' => __('english.ASST_WARD_LEADER_FEMALE'),
            '7' => __('english.PLATOON_MEMBER'),
        ];

        if (!empty($id)) {
            return $wardMemberType[$id];
        } else {
            return $wardMemberType;
        }
    }

    public static function platoonType($id = null)
    {
        $platoonType = [
            '1' => __('english.MALE_PLATOON'),
            '2' => __('english.MALE_COMPANY'),
            '3' => __('english.FEMALE_PLATOON'),
        ];

        if (!empty($id)) {
            return $platoonType[$id];
        } else {
            return $platoonType;
        }
    }
    public static function ansarType($id = null)
    {
        $ansarType = [
            '1' => __('english.UPAZILA_SINGLE') . ' ' . __('english.ANSAR'),
            '2' => __('english.UNION') . ' ' . __('english.ANSAR'),
            '3' => __('english.WARD') . ' ' . __('english.ANSAR'),
        ];

        if (!empty($id)) {
            return $ansarType[$id];
        } else {
            return $ansarType;
        }
    }


    public static function massMemberTypeArr($id = null)
    {
        $massMemberTypeList = [
            '1' => __('english.VDP_MEMBER'),
            // '2' => __('english.UPAZILA_ANSAR_MEMBER'),
            // '3' => __('english.UNION_ANSAR_MEMBER'),
            // '4' => __('english.WARD_ANSAR_MEMBER'),
        ];

        if (!empty($id)) {
            return $massMemberTypeList[$id];
        } else {
            return $massMemberTypeList;
        }
    }

    //for log generate
    public static function getLogInfo($adminId, $affectedeId, $type, $action)
    {

        $agent = new Agent();
        $platform = $agent->platform();
        $browser = $agent->browser();
        $ipAddress = Request::ip();

        $loginDate = date("Y-m-d");
        $dateTime = date("Y-m-d H:i:s");
        $uniquid = uniqid();

        $infoArr = [$uniquid => ['user_id' => $affectedeId, 'date_time' => $dateTime, 'action' => $action, 'operating_system' => $platform, 'browser' => $browser, 'ip_address' => $ipAddress]];
        Self::logGenerate($adminId, $loginDate, $type, $infoArr);
    }

    public static function logGenerate($userId, $loginDate, $typeId, $infoArr)
    {
        $userLogInfo = LogHistory::where(['user_id' => $userId, 'login_date' => $loginDate, 'type_id' => $typeId])->first();

        if (!empty($userLogInfo->login_info)) {
            $preLogInfo = json_decode($userLogInfo->login_info, true);
        }

        if (!empty($preLogInfo)) {
            $finalLogInfoJson = array_merge($preLogInfo, $infoArr);
            $logInfoJson = json_encode($finalLogInfoJson);
            $userLogInfo->login_info = $logInfoJson;
            if ($userLogInfo->save()) {
                return true;
            } else {
                return false;
            }
        } else {
            $json_infoArr = json_encode($infoArr);
            $logHistory = new LogHistory();
            $logHistory->user_id = !empty($userId) ? $userId : '';
            $logHistory->login_date = !empty($loginDate) ? $loginDate : '';
            $logHistory->type_id = !empty($typeId) ? $typeId : '';
            $logHistory->login_info = $json_infoArr;

            if ($logHistory->save()) {
                return true;
            } else {
                return true;
            }
        }
    }



    public static function logTypeList()
    {
        $typeList = [
            '2' => __('english.USER'),
            '3' => __('english.MEMBER'),
        ];
        return $typeList;
    }





    public static function getPermissionList()
    {
        $permissionFile = '';
        if (Storage::disk('public')->exists('others/permission_list.json')) {
            $permissionFile = Storage::disk('public')->get('others/permission_list.json');
        }

        $permissionArr = json_decode($permissionFile, true); // Decode as an associative array for easier handling.

        return $permissionArr;
    }

    public static function isPermissionExists($routeName)
    {
        //routeName should be single. not accepted with comma.
        $user = auth()->user();
        $permissionExists = false;

        if ($routeName && $user->userPermission) {
            $permissionList = $user->userPermission->permission_list;

            // Ensure the permission list is decoded and processed correctly
            $permissions = json_decode($permissionList, true); // Assuming it's stored as a JSON string in the database

            if (!empty($permissions)) {
                foreach ($permissions as $permission) {
                    // Check for direct matches or comma-separated matches
                    $permissionArray = is_array($permission) ? $permission : explode(",", $permission);
                    if (in_array($routeName, $permissionArray)) {
                        $permissionExists = true;
                        break;
                    }
                }
            }
        }

        return $permissionExists;
    }


    public static function getMemberGroupPermissionList()
    {
        $permissionFile = '';
        if (Storage::disk('public')->exists('others/member_group_permission_list.json')) {
            $permissionFile = Storage::disk('public')->get('others/member_group_permission_list.json');
        }

        $permissionArr = json_decode($permissionFile, true); // Decode as an associative array for easier handling.

        return $permissionArr;
    }

    public static function isMemberGroupPermissionExists($routeName)
    {
        //routeName should be single. not accepted with comma.
        $memberGroupId = Auth::guard('members')->user()->member_group_id;
        $permissionList = MemberGroupPermission::where('member_group_id', $memberGroupId)->value('permission_list');
        $permissionExists = false;

        if ($routeName && $permissionList) {

            // Ensure the permission list is decoded and processed correctly
            $permissions = json_decode($permissionList, true); // Assuming it's stored as a JSON string in the database

            if (!empty($permissions)) {
                foreach ($permissions as $permission) {
                    // Check for direct matches or comma-separated matches
                    $permissionArray = is_array($permission) ? $permission : explode(",", $permission);
                    if (in_array($routeName, $permissionArray)) {
                        $permissionExists = true;
                        break;
                    }
                }
            }
        }

        return $permissionExists;
    }


    public static function convertBanglaToEnglish($number)
    {
        $bangla = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        return str_replace($bangla, $english, $number);
    }

    public static function AddZeroBeforeNumber($number)
    {
        // Ensure it's a string to handle leading zeros correctly
        $number = (string) $number;

        // Check if the number starts with '0'
        if (strpos($number, '0') === 0) {
            return $number;
        }

        // Concatenate '0' at the beginning
        return '0' . $number;
    }

    public static function convertBengaliDate($bengaliDate)
    {
        // Array of Bengali digits
        $bengaliDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        // Array of English digits
        $englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        // Convert Bengali numbers to English numbers
        $englishDate = str_replace($bengaliDigits, $englishDigits, $bengaliDate);

        // Ensure the date has correct separators (Replace `/` with `-`)
        $formattedDate = str_replace('/', '-', $englishDate);

        // Validate the date format
        if (!preg_match('/^\d{2}-\d{2}-\d{4}$/', $formattedDate)) {
            return null; // Return null if the date format is incorrect
        }

        return $formattedDate;
    }

    public static function formatExcelDate($date)
    {
        // Trim spaces before and after the date
        $date = trim($date);

        // Convert Bengali numbers to English numbers
        $date = str_replace(
            ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            $date
        );

        // If it's a number, assume it's an Excel serial number
        if (is_numeric($date)) {
            return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date)->format('Y-m-d');
        }

        // Define supported date formats
        $formats = [
            'd-m-Y',
            'd-m-y',
            'j-n-Y',
            'j-n-y',
            'd/m/Y',
            'd/m/y',
            'j/n/Y',
            'j/n/y',
            'd.m.Y',
            'd.m.y',
            'j.n.Y',
            'j.n.y',
            'Y-m-d',
            'Y/m/d',
            'M d, Y',
            'd M Y'
        ];

        // Try to parse the date
        foreach ($formats as $format) {
            $parsedDate = \DateTime::createFromFormat($format, $date);
            if ($parsedDate) {
                return $parsedDate->format('Y-m-d'); // Convert to MySQL format
            }
        }

        return null; // Return null if no format matches
    }




    /*--------------------NID Server API: Start-------------------------*/

    // public static function getNIDServerToken()
    // {

    //     $curl = curl_init();
    //     $nid_api_user = env('ANSAR_NID_USER');
    //     $nid_api_pass = env('ANSAR_NID_PASSWORD');
    //     $nid_auth_login_url = env('ANSAR_NID_AUTH_LOGIN_URL');

    //     curl_setopt_array($curl, array(
    //         CURLOPT_URL => $nid_auth_login_url,
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_ENCODING => '',
    //         CURLOPT_MAXREDIRS => 10,
    //         CURLOPT_TIMEOUT => 0,
    //         CURLOPT_FOLLOWLOCATION => true,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => 'POST',
    //         CURLOPT_SSL_VERIFYPEER => true,
    //         CURLOPT_POSTFIELDS => '{
    //             "username":"' . $nid_api_user . '",
    //             "password":"' . $nid_api_pass . '"
    //         }',
    //         CURLOPT_HTTPHEADER => array(
    //             'Content-Type: application/json'
    //         ),
    //     ));

    //     $response = curl_exec($curl);
    //     $errno = curl_errno($curl);
    //     $err = curl_error($curl);

    //     curl_close($curl);

    //     if ($errno) {
    //         return "cURL Error #:" . $err;
    //     } else {
    //         $er_array = json_decode($response, true);
    //         return $er_array;
    //     }
    // }

    // public static function getNIDResponse($token, $post_data)
    // {
    //     $curl = curl_init();
    //     $data = json_encode($post_data);
    //     $nid_data_fetch_url = env('ANSAR_NID_DATA_FETCH_URL');

    //     curl_setopt_array($curl, array(
    //         CURLOPT_URL => $nid_data_fetch_url,
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_ENCODING => '',
    //         CURLOPT_MAXREDIRS => 10,
    //         CURLOPT_TIMEOUT => 0,
    //         CURLOPT_FOLLOWLOCATION => true,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => 'POST',
    //         CURLOPT_SSL_VERIFYPEER => true,
    //         CURLOPT_POSTFIELDS => $data,
    //         CURLOPT_HTTPHEADER => array(
    //             'Authorization: Bearer ' . $token,
    //             'Content-Type: application/json'
    //         ),
    //     ));

    //     $response = curl_exec($curl);
    //     $errno = curl_errno($curl);
    //     $err = curl_error($curl);

    //     curl_close($curl);
    //     if ($errno) {
    //         return "cURL Error #:" . $err;
    //     } else {
    //         $er_array = json_decode($response, true);
    //         return $er_array;
    //     }
    // }


    /*--------------------NID Server API: End-------------------------*/


    /*--------------------Bulk SMS: Start-------------------------*/
    // public static function sendSms($data)
    // {
    //     //this is a dummy response for test without sending real sms, please remove this in production
    //     //start here
    //     $sendSmsResponseDummy = [
    //         "requestId" => "123456789",
    //         "reply" => [
    //             [
    //                 "statuscode" => 0,
    //                 "statusname" => "Success",
    //                 "recipient" => "01111111111",
    //                 "messagedata" => "This is dummy response!",
    //                 "errorCode" => 0,
    //                 "errorText" => ""
    //             ]
    //         ]
    //     ];
    //     return $sendSmsResponseDummy;
    //     //end here

    //     $mobileNo = "8801777313363";
    //     // $mobileNo = "88" . $data['mobile_no'];
    //     $msg = isset($data['message']) ? $data['message'] : '';
    //     $responseArr = json_decode(self::message($mobileNo, $msg), true);

    //     return $responseArr;
    // }

    // public static function message($mobileNo, $msg)
    // {
    //     $ch = curl_init();
    //     $route['sms_route'] = env('CHANNEL_URL');
    //     $route['channel_username'] = env('CHANNEL_USERNAME');
    //     $route['channel_password'] = env('CHANNEL_PASSWORD');

    //     $contentType = 1; //Non-Masking

    //     $apiUrl = $route['sms_route'];
    //     $digit12 = '26' . date('YmdHis');

    //     $requesteid = $digit12;

    //     $message = $msg;

    //     curl_setopt($ch, CURLOPT_URL, $apiUrl);
    //     curl_setopt($ch, CURLOPT_POST, 1);
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, "authUser=" . $route['channel_username'] . "&authAccess=" . $route['channel_password'] . "&destination=" . $mobileNo . "&text=" . urlencode($message) . "&requestId=" . $requesteid . " &contentType=" . $contentType);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     $server_output = curl_exec($ch);
    //     curl_close($ch);

    //     return $server_output;
    // }
    /*--------------------Bulk SMS : End-------------------------*/


    /*--------------------Bulk SMS with SSL: Start-------------------------*/

    public static function sendSms($data)
    {
        // Dummy responses for testing without sending real SMS
        $sendSmsResponseSuccessDummy = [
            "status" => "SUCCESS",
            "status_code" => 200,
            "error_message" => "",
            "smsinfo" => [
                [
                    "sms_status" => "SUCCESS",
                    "status_message" => "Success",
                    "msisdn" => "8801756167187",
                    "sms_type" => "BN",
                    "sms_body" => "আপনার যাচাইকরণ ওটিপি হল 395678, যা এ ভি এম আই এস ওয়েবসাইট দ্বারা তৈরি করা হয়েছে। এই ওটিপির মেয়াদ ৫ মিনিট।",
                    "csms_id" => 1743957659,
                    "reference_id" => "67f2ae9b97bbf815945"
                ]
            ]
        ];

        $sendSmsResponseFailDummy = [
            "status" => "FAILED",
            "status_code" => 4025,
            "error_message" => "Invalid MSISDN",
            "smsinfo" => [
                [
                    "sms_status" => "INVALID",
                    "status_message" => "Invalid MSISDN",
                    "msisdn" => "880177731336377",
                    "sms_type" => "",
                    "sms_body" => "আপনার যাচাইকরণ ওটিপি হল 947335, যা এ ভি এম আই এস ওয়েবসাইট দ্বারা তৈরি করা হয়েছে। এই ওটিপির মেয়াদ ৫ মিনিট।",
                    "csms_id" => 1743957797,
                    "reference_id" => ""
                ]
            ]
        ];

        $mobileNo = "88" . (isset($data['mobile_no']) ? $data['mobile_no'] : '');
        // $mobileNo = "8801777313363";
        $message = isset($data['message']) ? $data['message'] : '';

        $options = [
            'api_token' => env('SSL_API_TOKEN'),
            'sid'       => env('SSL_SID'),
            'msisdn'    => $mobileNo,
            'sms'       => $message,
            'csms_id'   => now()->timestamp
        ];

        $sslUrl = env('SSL_URL');
        $dummyResponse = true;
        // Toggle between dummy and real responses
        if ($dummyResponse == true) {
            $response = rand(0, 1) ? $sendSmsResponseSuccessDummy : $sendSmsResponseFailDummy;
            $response = $sendSmsResponseSuccessDummy;
        } else {
            try {
                $response = Http::post($sslUrl, $options);
                // $result = $response->json();
            } catch (\Exception $e) {
                return ['status' => 'fail', 'response' => $e->getMessage(), 'message' => 'SMS not sent!'];
            }
        }
        // dd($response->json());
        // Process the response
        if (isset($response['status']) && $response['status'] === 'SUCCESS' && isset($response['smsinfo'][0]['sms_status']) && $response['smsinfo'][0]['sms_status'] === 'SUCCESS') {
            return ['status' => 'success', 'response' => $response, 'message' => 'SMS has been sent successfully!'];
        } else {
            return ['status' => 'fail', 'response' => $response, 'message' => isset($response['error_message']) ? $response['error_message'] : 'SMS not sent!'];
        }
    }

    /*--------------------Bulk SMS with SSL: END-------------------------*/

    public static function convertEnglishToBangla($number)
    {
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $bangla = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return str_replace($english, $bangla, $number);
    }

    public static function convertDateToBengali($date)
    {
        // Define English and Bengali equivalents for months and numbers
        $englishMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $bengaliMonths = ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'];

        $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $bengaliNumbers = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

        // Replace English month with Bengali month
        $date = str_replace($englishMonths, $bengaliMonths, $date);

        // Replace English numbers with Bengali numbers
        $date = str_replace($englishNumbers, $bengaliNumbers, $date);

        return $date;
    }


    public static function getGenderListBn($id = null)
    {
        $genderList = [
            '1' => __('bangla.MALE'),
            '2' => __('bangla.FEMALE'),
            // '3' => __('english.OTHER'),
        ];

        if (!empty($id)) {
            return $genderList[$id];
        } else {
            return $genderList;
        }
    }

    public static function addressTypeListBn($id = null)
    {
        $addressTypeList = [
            '1' => __('bangla.GENERIC'),
            '2' => __('bangla.CITY_CORPORATION'),
            '3' => __('bangla.POURASHAVA'),
        ];

        if (!empty($id)) {
            return $addressTypeList[$id];
        } else {
            return $addressTypeList;
        }
    }

    public static function pourashavaTypeArrBn($id = null)
    {
        $pourashavaTypeList = [
            '1' => __('bangla.DISTRICT_POURASHAVA'),
            '2' => __('bangla.UPAZILA_POURASHAVA'),
        ];

        if (!empty($id)) {
            return $pourashavaTypeList[$id];
        } else {
            return $pourashavaTypeList;
        }
    }

    public static function convertTo12HourFormat($time)
    {
        return date("h:i A", strtotime($time));
    }

    public static function formatDateWithSuffix($dateStr)
    {
        $timestamp = strtotime($dateStr);
        $day = date('j', $timestamp);
        $month = date('F', $timestamp); // Full month name

        // Get ordinal suffix
        if ($day >= 11 && $day <= 13) {
            $suffix = 'th';
        } else {
            switch ($day % 10) {
                case 1:
                    $suffix = 'st';
                    break;
                case 2:
                    $suffix = 'nd';
                    break;
                case 3:
                    $suffix = 'rd';
                    break;
                default:
                    $suffix = 'th';
                    break;
            }
        }

        return $day . $suffix . ' ' . $month;
    }
}
