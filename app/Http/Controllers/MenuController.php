<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\MenuType; //model class
use App\Models\Menu; //model class
use App\Models\Content;
use App\Models\ContentCategory; //model class
use Session;
use Auth;
use Redirect;
use File;
use Input;
use PDF;
use URL;
use Helper;
use Illuminate\Http\Request;

class MenuController extends Controller
{

    private $controller = 'Menu';

    public function index(Request $request)
    {

        //get array for searching datalist option
        $nameArr = Menu::select('title')->orderBy('id', 'asc')->get();

        //get user group for dropdown option
        $menuTypeArr = array('0' => __('english.SELECT_TYPES_OPT')) + MenuType::orderBy('name', 'asc')->pluck('name', 'id')->toArray();

        //passing param for custom function
        $qpArr = $request->all();



        //get data

        $targetList = Menu::join('ks_menu_type', 'ks_menu.type_id', '=', 'ks_menu_type.id')
            ->leftjoin('ks_content', 'ks_menu.content_id', '=', 'ks_content.id')
            ->select(
                'ks_menu.id',
                'ks_menu_type.name as type_name',
                'ks_menu_type.id as type_id',
                'ks_content.title as content_name',
                'ks_content.id as content_id',
                'ks_menu.title',
                'ks_menu.icon',
                'ks_menu_type.route',
                'ks_menu.type_id',
                'ks_menu.content_id',
                'ks_menu.icon_image',
                'ks_menu.order',
                'ks_menu.open_new_tab',
                'ks_menu.status_id',
                'ks_menu.url',
                'ks_menu.parent_id'
            )
            ->orderByRaw('ks_menu.order = 0')
            ->orderBy('ks_menu.order', 'asc')
            ->orderBy('ks_menu.title', 'asc');

        //begin filter
        $searchText = $request->fil_search;

        if (!empty($searchText)) {
            $targetList->where(function ($query) use ($searchText) {
                $query->where('ks_menu.title', 'LIKE', '%' . $searchText . '%');
            });
        }
        if (!empty($request->fil_type_id)) {
            $targetList = $targetList->where('ks_menu.type_id', '=', $request->fil_type_id);
        }

        //end filter
        //$menuArr = $targetList->paginate(10);
        $menuArr = $targetList->paginate(Session::get('paginatorCount'));
        $menuObj = $menuArr;
        $menuArr = $menuArr->toArray();
        $menuArr = $menuArr['data'];

        if (!empty($menuArr)) {
            foreach ($menuArr as $key => $item) {
                $menuArr[$key]['parent_name'] = $this->findLastParent($item['id'], $item['parent_id']);
            }
        }

        //change page number after delete if no data has current page
        if (empty($menuArr) & isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/menu?page=' . $page);
        }

        $iconList = [
            '0' => '-- Select Icon --',
            'fa fa-home' => '<i class="fa fa-home"></i> Home',
            'fa fa-info' => '<i class="fa fa-info"></i> Infonfo',
            'fa fa-file-text-o' => '<i class="fa fa-file-text-o"></i> File',
            'fa fa-book' => '<i class="fa fa-book"></i> Book',
            'fa fa-picture-o' => '<i class="fa fa-picture-o"></i> Picture',
            'fa fa-envelope-o' => '<i class="fa fa-envelope-o"></i> Envelope',
            'fa fa-newspaper-o' => '<i class="fa fa-newspaper-o"></i> Newspaper',
            'fa fa-area-chart' => '<i class="fa fa-area-chart"></i> Area Chart',
            'fa fa-pie-chart' => '<i class="fa fa-pie-chart"></i> Pie Chart',
            'fa fa-bars' => '<i class="fa fa-bars"></i> Bars'
        ];

        return view('menu.index')->with(compact('qpArr', 'menuArr', 'nameArr', 'menuTypeArr', 'menuObj', 'iconList'));
    }

    public function create(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $parentArr = array();
        $typeId = $request->type_id;
        $parentsList = Menu::select('title', 'parent_id', 'id')->get();

        if (!empty($parentsList)) {
            foreach ($parentsList as $key => $item) {
                if (!empty($item->parent_id)) {
                    $parentArr[$item->id] = $item->title . ' &raquo; ' . $this->findLastParent($item->id, $item->parent_id);
                } else {
                    $parentArr[$item->id] = $item->title;
                }
            }
        }

        $parentsArr = array('' => __('english.SELECT_PARENTS_OPT')) + $parentArr;
        $typeArr = array('' => __('english.SELECT_TYPES_OPT')) + MenuType::orderBy('name', 'ASC')->pluck('name', 'id')->toArray();


        $orderList = array('0' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);


        $iconList = [
            '0' => '-- Select Icon --',
            'fa fa-home' => '<i class="fa fa-home"></i> Home',
            'fa fa-info' => '<i class="fa fa-info"></i> Info',
            'fa fa-file-text-o' => '<i class="fa fa-file-text-o"></i> File',
            'fa fa-book' => '<i class="fa fa-book"></i> Book',
            'fa fa-picture-o' => '<i class="fa fa-picture-o"></i> Picture',
            'fa fa-envelope-o' => '<i class="fa fa-envelope-o"></i> Envelope',
            'fa fa-newspaper-o' => '<i class="fa fa-newspaper-o"></i> Newspaper',
            'fa fa-area-chart' => '<i class="fa fa-area-chart"></i> Area Chart',
            'fa fa-pie-chart' => '<i class="fa fa-pie-chart"></i> Pie Chart',
            'fa fa-bars' => '<i class="fa fa-bars"></i> Bars'
        ];
        // $bannerCatList = ['0' => __('english.SELECT_BANNER_CATEGORY_OPT')] + BannerCategory::where('status', 1)->pluck('title', 'id')->toArray();
        return view('menu.create')->with(compact('qpArr', 'parentsArr', 'typeId', 'typeArr', 'orderList', 'lastOrderNumber', 'iconList'));
    }

    public function getOrder(Request $request)
    {
        $orderList = array('0' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);

        if (!empty($orderList)) {
            $view = view('menu.order', compact('orderList'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function store(Request $request)
    {

        //passing param for custom function
        $qpArr = $request->all();

        //use for back default page after operation
        $pageNumber = $qpArr['filter'];

        //validation rules
        $rules = [
            'type_id' => 'required|not_in:0',
            'title' => 'required',
        ];

        if (!empty($request->order_id)) {
            $rules['order'] = 'numeric';
        }

        if ($request->type_id == '5') {
            $rules['content_cat_id'] = 'required|not_in:0';
        }

        if (!empty($request->content_cat_id)) {
            $rules['content_id'] = 'required|not_in:0';
        }

        if (!empty($request->file('icon_image'))) {
            $rules['icon_image'] = 'max:2048|mimes:jpeg,jpg,png,gif,bmp';
        }


        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect('menu/create' . $pageNumber)
                ->withInput($request->except('upload_file'))
                ->withErrors($validator);
        }

        //Icon Image upload
        $iconImage = $request->file('icon_image');
        if (!empty($iconImage)) {
            $iconImageName = uniqid() . "_" . Auth::user()->id . "." . $iconImage->getClientOriginalExtension();
            $uploadSuccessImage = $iconImage->move('public/uploads/menu/iconImage/', $iconImageName);
        }

        $target = new Menu;
        $target->title = $request->title;
        $target->parent_id = !empty($request->parent_id) ? $request->parent_id : null;
        $target->url = $request->url;
        $target->type_id = $request->type_id;
        $target->order = $request->order;
        $target->content_id = $request->content_id;
        $target->content_cat_id = $request->content_cat_id;
        $target->status_id = $request->status_id;
        $target->open_new_tab = $request->open_new_tab;
        $target->top_bar = $request->top_bar;
        $target->menu_bar = '1';
        $target->center_menu = $request->center_menu;
        $target->icon_image = !empty($iconImageName) ? $iconImageName : null;

        // echo '<pre>';print_r($target);exit;

        if ($target->save()) {
            //Helper :: insertOrder($this->controller, $request->order_id, $target->id, $target->type_id, 'type_id');
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', $request->title . __('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return redirect('menu');
        } else {
            Session::flash('error', $request->title . __('english.COULD_NOT_BE_CREATED_SUCESSFULLY'));
            return redirect('menu/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id)
    {
        //passing param for custom function
        $qpArr = $request->all();
        //get id wise data
        $target = Menu::find($id);
        $catId = $target->content_cat_id;
        $typeId = $target->type_id;


        $parentArr = array();
        $parentsList = Menu::select('title', 'parent_id', 'id')->get();

        if (!empty($parentsList)) {
            foreach ($parentsList as $key => $item) {
                if (!empty($item->parent_id)) {
                    $parentArr[$item->id] = $item->title . ' &raquo; ' . $this->findLastParent($item->id, $item->parent_id);
                } else {
                    $parentArr[$item->id] = $item->title;
                }
            }
        }


        $parentsArr = array('' => __('english.SELECT_PARENTS_OPT')) + $parentArr;

        $typeArr = array('' => __('english.SELECT_TYPES_OPT')) + MenuType::orderBy('name', 'ASC')->pluck('name', 'id')->toArray();
        $contentList = array('0' => __('english.SELECT_CONTENT_OPT')) + Content::where('content_cat_id', $catId)->pluck('title', 'id')->toArray();

        $orderList = array('0' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        $iconList = [
            '0' => '-- Select Icon --',
            'fa fa-home' => '<i class="fa fa-home"></i> Home',
            'fa fa-info' => '<i class="fa fa-info"></i> Info',
            'fa fa-file-text-o' => '<i class="fa fa-file-text-o"></i> File',
            'fa fa-book' => '<i class="fa fa-book"></i> Book',
            'fa fa-picture-o' => '<i class="fa fa-picture-o"></i> Picture',
            'fa fa-envelope-o' => '<i class="fa fa-envelope-o"></i> Envelope',
            'fa fa-newspaper-o' => '<i class="fa fa-newspaper-o"></i> Newspaper',
            'fa fa-area-chart' => '<i class="fa fa-area-chart"></i> Area Chart',
            'fa fa-pie-chart' => '<i class="fa fa-pie-chart"></i> Pie Chart',
            'fa fa-bars' => '<i class="fa fa-bars"></i> Bars'
        ];
        $contentCatList = array('0' => __('english.SELECT_CONTENT_CATEGORY_OPT')) + ContentCategory::pluck('title', 'id')->toArray();

        $orderInfoParentWise = Menu::where('parent_id', $target->parent_id)->select('title', 'order')->orderBy('order', 'asc')->get();

        return view('menu.edit')->with(compact('qpArr', 'target', 'contentList', 'typeId', 'parentsArr', 'typeArr', 'orderList', 'iconList', 'contentCatList', 'orderInfoParentWise'));
    }

    public function update(Request $request, $id)
    {

        $target = Menu::find($id);
        $presentOrder = $target->order;

        //begin back same page after update
        $qpArr = $request->all();

        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $rules = [
            'type_id' => 'required|not_in:0',
            'title' => 'required',
        ];

        if (!empty($request->file('icon_image'))) {
            $rules['icon_image'] = 'max:2048|mimes:jpeg,jpg,png,gif,bmp';
        }

        if (!empty($request->order)) {
            $rules['order'] = 'numeric';
        }

        if ($request->type_id == '5') {
            $rules['content_cat_id'] = 'required|not_in:0';
            $rules['content_id'] = 'required|not_in:0';
        }

        $validator = Validator::make($request->all(), $rules);

        //echo '<pre>';print_r($validator->errors());exit;

        if ($validator->fails()) {
            return redirect('menu/' . $id . '/edit' . $pageNumber)
                ->withInput($request->all)
                ->withErrors($validator);
        }


        $target->title = $request->title;
        $target->parent_id = !empty($request->parent_id) ? $request->parent_id : null;
        $target->url = $request->url;
        $target->type_id = $request->type_id;
        $target->order = $request->order;
        $target->content_id = $request->content_id;
        $target->content_cat_id = $request->content_cat_id;
        $target->status_id = $request->status_id;
        $target->open_new_tab = $request->open_new_tab;
        $target->top_bar = $request->top_bar;
        $target->menu_bar = '1';
        $target->center_menu = $request->center_menu;

        //icon image update
        //  if ($request->hasFile('icon_image')) {
        // 	$img = $request->file('icon_image');
        // 	$full_name = uniqid() . '.' . $img->getClientOriginalExtension();
        // 	$path = "public/uploads/menu/iconImage/";
        // 	$img->move($path, $full_name);
        // 	$target->icon_image = $full_name;
        //  }

        $iconImage = $request->file('icon_image');

        if (!empty($iconImage)) {
            $prevIconName = 'public/uploads/menu/iconImage/' . $target->icon_image;
            //delete previous image
            if (File::exists($prevIconName)) {
                if (File::delete($prevIconName));
            }
            $iconImageName = uniqid() . "_" . Auth::user()->id . "." . $iconImage->getClientOriginalExtension();
            $uploadSuccessImg = $iconImage->move('public/uploads/menu/iconImage/', $iconImageName);
        }
        $target->icon_image = !empty($iconImageName) ? $iconImageName : $request->icon_image;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', $request->title . __('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return redirect('menu' . $pageNumber);
        } else {
            Session::flash('error', $request->title . __('english.COUD_NOT_BE_UPDATED'));
            return redirect('menu/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id)
    {

        $target = Menu::find($id);

        //begin back same page after update
        $qpArr = $request->all();

        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('english.INVALID_DATA_ID'));
        }


        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order);
            Session::flash('error', $target->title . __('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', $target->title . __('english.COULD_NOT_BE_DELETED'));
        }
        return redirect('menu' . $pageNumber);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . $request->fil_search . '&fil_type_id=' . $request->fil_type_id;
        return Redirect::to('menu?' . $url);
    }

    public function findLastParent($targetId = null, $parentId = null)
    {

        if (!isset($this->catString[$targetId])) {
            $this->catString[$targetId] = '';
        }

        if (!empty($parentId)) {
            $parentArr = Menu::where('id', '=', $parentId)->first();

            if (!empty($parentArr)) {
                $this->catString[$targetId] = $this->catString[$targetId] . ' &raquo; ' . $parentArr->title;
            }

            if (!empty($parentArr->id)) {

                $this->findLastParent($targetId, $parentArr->parent_id);
            }
        }

        return trim($this->catString[$targetId], " &raquo;");
        // return $this->catString[$targetId];
    }

    public function getParentWiseOrder(Request $request)
    {
        $parentId = $request->parent_id;

        $orderInfoParentWise = Menu::where('parent_id', $parentId)->select('title', 'order')->orderBy('order', 'asc')->get();

        // Generate HTML list items as a string
        $html = '';
        if ($orderInfoParentWise->isNotEmpty()) {
            $html = '
                <div style="justify-content: center; align-items: center; margin: 20px;">
                    <p style="text-align: center; font-size: 16px; font-weight: 600; margin-bottom: 10px;">
                        Menu ordering details
                    </p>
                    <div style="width: 300px; max-height: 200px; overflow-y: auto; border: 1px solid #ccc; border-radius: 8px; margin-left: 195px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr>
                                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left; background-color: #f2f2f2;">Menu</th>
                                    <th style="border: 1px solid #ddd; padding: 8px; text-align: right; background-color: #f2f2f2;">Order</th>
                                </tr>
                            </thead>
                            <tbody>';
            foreach ($orderInfoParentWise as $data) {
                $html .= "
                                <tr>
                                    <td style='border: 1px solid #ddd; padding: 8px;'>{$data->title}</td>
                                    <td style='border: 1px solid #ddd; padding: 8px; text-align: right;'>{$data->order}</td>
                                </tr>";
            }
            $html .= '
                            </tbody>
                        </table>
                    </div>
                </div>';
        }

        return response()->json(['html' => $html]);
    }
    public function getTypeWiseField(Request $request)
    {

        $typeId = $request->type_id;

        $contentList = array('0' => __('english.SELECT_CONTENT_OPT')) + Content::pluck('title', 'id')->toArray();
        $contentCatList = array('0' => __('english.SELECT_CONTENT_CATEGORY_OPT')) + ContentCategory::pluck('title', 'id')->toArray();
        $view = view('menu.display', compact('typeId', 'contentList', 'contentCatList'))->render();
        return response()->json(['html' => $view]);
    }


    public function getContentName(Request $request)
    {

        $typeId = $request->type_id;
        $catId = $request->content_cat_id;

        $contentCatList = array('0' => __('english.SELECT_CONTENT_CATEGORY_OPT')) + ContentCategory::pluck('title', 'id')->toArray();

        $contentList = array('0' => __('english.SELECT_CONTENT_OPT')) + Content::where('content_cat_id', $catId)->where('status_id', 1)->pluck('title', 'id')->toArray();

        // return $contentList;
        $view = view('menu.display', compact('contentList', 'catId', 'typeId', 'contentCatList'))->render();
        return response()->json(['html' => $view]);
    }


    // public function getContentNameEdit(Request $request)
    // {
    //     $catId = $request->content_cat_id;

    //     $contentList = array('0' => __('english.SELECT_CONTENT_OPT')) + Content::where('content_cat_id', $catId)->pluck('title', 'id')->toArray();

    //     $view = view('menu.content', compact('contentList'))->render();
    //     return response()->json(['html' => $view]);
    // }


    public function setRecordPerPage(Request $request)
    {

        $referrerArr = explode('?', URL::previous());
        $queryStr = '';
        if (!empty($referrerArr[1])) {
            $queryParam = explode('&', $referrerArr[1]);
            foreach ($queryParam as $item) {
                $valArr = explode('=', $item);
                if ($valArr[0] != 'page') {
                    $queryStr .= $item . '&';
                }
            }
        }

        $url = $referrerArr[0] . '?' . trim($queryStr, '&');

        if ($request->record_per_page > 999) {
            Session::flash('error', __('english.NO_OF_RECORD_MUST_BE_LESS_THAN_999'));
            return redirect($url);
        }

        if ($request->record_per_page < 1) {
            Session::flash('error', __('english.NO_OF_RECORD_MUST_BE_GREATER_THAN_1'));
            return redirect($url);
        }

        $request->session()->put('paginatorCount', $request->record_per_page);
        return redirect($url);
    }
}
