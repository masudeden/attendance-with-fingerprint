<?php

namespace App\Http\Controllers;

use App\Models\ContactInfo;
use App\Models\ImportantLink;
use App\Models\Menu;
use App\Models\Message;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class FrontendAutoLoaderController extends Controller
{
    public static function getMenu()
    {
        $menuArr = Self::getChildren(0);

        // Parent Menus Part
        $parentsMenu = Cache::remember('parents_menu', 3600, function () {
            return Menu::join('menu_type', 'menu.type_id', '=', 'menu_type.id')
                ->where('menu.status_id', '1')
                ->where('menu.parent_id', '0')
                ->select(
                    'menu.id',
                    'menu_type.route',
                    'menu.title',
                    'menu.icon',
                    'menu.parent_id',
                    'menu.type_id',
                    'menu.url',
                    'menu.status_id',
                    'menu.top_bar',
                    'menu.menu_bar',
                    'menu.center_menu',
                    'menu.icon_image'
                )
                ->get();
        });

        $parentMenuIds = $parentsMenu->pluck('id')->toArray();

        $childMenuIds = Cache::remember('child_menu_ids', 3600, function () use ($parentMenuIds) {
            return DB::table('menu')
                ->whereIn('parent_id', $parentMenuIds)
                ->where('status_id', 1)
                ->pluck('parent_id')
                ->toArray();
        });

        $withOutChild = $parentsMenu->reject(function ($menu) use ($childMenuIds) {
            return in_array($menu->id, $childMenuIds);
        })->toArray();

        $withChild = collect($menuArr)->filter(function ($menu) use ($childMenuIds) {
            return in_array($menu['id'], $childMenuIds);
        })->toArray();

        return $menuArr;
    }

    public static function getChildren($parent)
    {
        $menusArr = Cache::remember("menus_parent_{$parent}", 3600, function () use ($parent) {
            $query = Menu::join('menu_type', 'menu.type_id', '=', 'menu_type.id', 'inner')
                ->where('menu.status_id', '1')
                ->select(
                    'menu.id',
                    'menu.type_id',
                    'menu.content_id',
                    'menu.title',
                    'menu.icon',
                    'menu.url',
                    'menu.parent_id',
                    'menu_type.route',
                    'menu.open_new_tab',
                    'menu.top_bar',
                    'menu.menu_bar',
                    'menu.center_menu',
                    'menu.icon_image'
                )
                ->orderByRaw('menu.order = 0')
                ->orderBy('menu.order', 'asc')
                ->orderBy('menu.title', 'asc');

            if (!Auth::check()) {
                $query->where('login_status', 0);
            }

            return $query->get()->toArray();
        });

        $finalArr = array();

        if (!empty($menusArr)) {
            foreach ($menusArr as $row) {
                if ($row['parent_id'] == $parent) {
                    $finalArr[$row['id']] = $row;
                    if ($row['type_id'] == 2) {     //Custom Link
                        $finalArr[$row['id']]['target_url'] =  URL::to('/' . $row['url']);
                    } elseif ($row['type_id'] == 5) {   //Content
                        $finalArr[$row['id']]['target_url'] = URL::to('/' . $row['route'] . '/' . $row['content_id'] . '/' . str_replace(' ', '-', $row['title']));
                    } else {                            //Any Other Type Menu i.e. partnet/member/
                        $finalArr[$row['id']]['target_url'] = URL::to('/' . $row['route']);
                    }
                    $finalArr[$row['id']]['child'] = Self::getChildren($row['id']);
                }
            }
        }

        return $finalArr;
    }

    public static function getOthersInfo()
    {
        $contactInfo = Cache::remember('contactInfo', 3600, fn() => ContactInfo::where('status_id', 1)->orderBy('order', 'asc')->first());
        $importantLinks = Cache::remember('importantLinks', 3600, fn() => ImportantLink::status('1')->orderBy('order', 'asc')->get());

        //Get Current date time
        $nowDateObj = new DateTime();
        $currentDateTime = $nowDateObj->format('Y-m-d H:i:s');
        $currentDate = $nowDateObj->format('Y-m-d');

        $scrollmessageList = Cache::remember('scrollmessageList', 60, fn() => Message::where('from_date', '<=', DB::raw("'" . $currentDate . "'"))
            ->where('to_date', '>=', DB::raw("'" . $currentDate . "'"))
            ->where('status', '1')
            ->orderBy('from_date', 'DESC')
            ->get());

        return [
            'contactInfo' => $contactInfo,
            'importantLinks' => $importantLinks,
            'scrollmessageList' => $scrollmessageList,
        ];
    }
}
