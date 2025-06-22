<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\ContentCategory; //model class
use App\Models\Content; //model class
use Session;
use Redirect;
use Auth;
use File;
use Input;
use PDF;
use URL;
use Helper;
use Illuminate\Http\Request;

class ContentController extends Controller
{

    private $controller = 'Content';

    public function index(Request $request)
    {

        //get array for searching datalist option
        $nameArr = Content::select('title')->orderBy('id', 'asc')->get();
        $contentCatList = array('0' => __('english.SELECT_CONTENT_CATEGORY_OPT')) + ContentCategory::pluck('title', 'id')->toArray();

        //passing param for custom function
        $qpArr = $request->all();

        //get data
        $targetArr = Content::select('*')->orderBy('order', 'asc');

        //begin filter
        $searchText = $request->fil_search;

        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('ks_content.title', 'LIKE', '%' . $searchText . '%')
                    ->orwhere('ks_content.description', 'LIKE', '%' . $searchText . '%');
            });
        }

        if (!empty($request->content_cat_id)) {
            $targetArr = $targetArr->where('content_cat_id', $request->content_cat_id);
        }
        //end filter

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/content?page=' . $page);
        }

        return view('website.content.index')->with(compact('qpArr', 'targetArr', 'nameArr', 'contentCatList'));
    }

    public function create(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();
        $contentCatList = array('0' => __('english.SELECT_CONTENT_CATEGORY_OPT')) + ContentCategory::pluck('title', 'id')->toArray();
        $orderList = array('0' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('website.content.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber', 'contentCatList'));
    }

    public function store(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        //use for back default page after operation
        $pageNumber = $qpArr['filter'];

        //validation rules
        $rules = [
            'content_cat_id' => 'required|not_in:0',
            'title' => 'required',
        ];

        if (!empty($request->file('featured_image'))) {
            $rules['featured_image'] = 'max:2048|mimes:jpeg,jpg,png,gif,bmp';
        }

        if (!empty($request->file('upload_file'))) {
            $rules['upload_file'] = 'max:2048|mimes:doc,docx,pdf,txt';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect('content/create' . $pageNumber)
                ->withInput($request->except('upload_file'))
                ->withErrors($validator);
        }
        //image upload
        $featuredImage = $request->file('featured_image');
        if (!empty($featuredImage)) {
            $featuredImageName = uniqid() . "_" . Auth::user()->id . "." . $featuredImage->getClientOriginalExtension();
            $uploadSuccessImage = $featuredImage->move('public/uploads/website/content/img/', $featuredImageName);
        }

        //file upload
        $file = $request->file('upload_file');
        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $fileOriginalName = $file->getClientOriginalName();
            $uploadSuccess = $file->move('public/uploads/website/content/file/', $fileName);
        }

        $target = new Content;
        $target->title = $request->title;
        $target->content_cat_id = $request->content_cat_id;
        $target->short_info = e($request->short_info);
        $target->description = e($request->description);
        $target->embed_type = $request->embed_type;
        $target->order = $request->order_id;
        $target->status_id = $request->status_id;
        $target->upload_file = !empty($fileName) ? $uploadSuccess->getPathname() : null;
        $target->upload_original = !empty($fileOriginalName) ? $fileOriginalName : null;

        $target->featured_image = !empty($featuredImageName) ? $featuredImageName : null;

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order_id, $target->id);
            Session::flash('success', $request->title . __('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return redirect('content');
        } else {
            Session::flash('error', $request->title . __('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return redirect('content/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id)
    {

        //passing param for custom function
        $qpArr = $request->all();

        //get id wise data
        $target = Content::find($id);
        $contentCatList = array('0' => __('english.SELECT_CONTENT_CATEGORY_OPT')) + ContentCategory::pluck('title', 'id')->toArray();
        $orderList = array('0' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($target)) {
            Session::flash('error', __('english.INVALID_DATA_ID'));
            return redirect('user');
        }

        return view('website.content.edit')->with(compact('qpArr', 'target', 'orderList', 'contentCatList'));
    }

    public function update(Request $request, $id)
    {

        $target = Content::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();

        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $rules = [
            'content_cat_id' => 'required|not_in:0',
            'title' => 'required',
        ];
        if (!empty($request->file('featured_image'))) {
            $rules['featured_image'] = 'max:2048|mimes:jpeg,jpg,png,gif,bmp';
        }

        if (!empty($request->file('upload_file'))) {
            $rules['upload_file'] = 'max:2048|mimes:doc,docx,pdf,txt';
        }
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect('content/' . $id . '/edit' . $pageNumber)
                ->withInput($request->all)
                ->withErrors($validator);
        }


        // if (is_null($request->file('upload_file'))) {
        //     $target->upload_file ? unlink(base_path($target->upload_file)) : null;
        //     $target->upload_file = null;
        // }



        $featuredImage = $request->file('featured_image');
        if (!empty($featuredImage)) {

            $prevImgName = 'public/uploads/website/content/img/' . $target->featured_image;

            //delete previous Image
            if (File::exists($prevImgName)) {
                File::delete($prevImgName);
            }

            $featuredImageName = uniqid() . "_" . Auth::user()->id . "." . $featuredImage->getClientOriginalExtension();
            $uploadSuccessImg = $featuredImage->move('public/uploads/website/content/img/', $featuredImageName);
        }


        $file = $request->file('upload_file');

        if (!empty($file)) {
            $prevfileName = 'public/uploads/website/content/file/' . $target->upload_file;
            //delete previous file
            if (File::exists($prevfileName)) {
                File::delete($prevfileName);
            }
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $fileOriginalName = $file->getClientOriginalName();
            $uploadSuccess = $file->move('public/uploads/website/content/file/', $fileName);
        }

        $target->title = $request->title;
        $target->content_cat_id = $request->content_cat_id;
        $target->short_info = e($request->short_info);
        $target->description = e($request->description);
        $target->embed_type = $request->embed_type;
        $target->status_id = $request->status_id;
        if (!empty($request->order_id)) {
            $target->order = $request->order_id;
        }
        $target->featured_image = !empty($featuredImageName) ? $featuredImageName : $request->prev_featured_image;

        $target->upload_file = !empty($fileName) ? $uploadSuccess->getPathname() : $request->upload_file;
        $target->upload_original = !empty($fileName) ? $fileOriginalName : $request->prev_upload_original;


        if ($target->save()) {
            Helper::updateOrder($this->controller, $request->order_id, $target->id, $presentOrder);
            Session::flash('success', $request->title . __('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return redirect('content' . $pageNumber);
        } else {
            Session::flash('error', $request->title . __('english.COULD_NOT_BE_UPDATED'));
            return redirect('content/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request,  $id)
    {

        $target = Content::find($id);
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        if (empty($target)) {
            Session::flash('error', __('english.INVALID_DATA_ID'));
        }

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        $dependencyArr = [
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('district' . $pageNumber);
            }
        }


        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order);
            //delete data related file
            $ImgName = 'public/uploads/website/content/img/' . $target->featured_image;
            if (File::exists($ImgName)) {
                File::delete($ImgName);
            }

            $fileName = 'public/uploads/website/content/file/' . $target->upload_file;
            if (File::exists($fileName)) {
                File::delete($fileName);
            }
            Session::flash('error', $target->title . __('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', $target->title . __('english.COULD_NOT_BE_DELETED'));
        }
        return redirect('content' . $pageNumber);
    }

    public function filter(Request $request)
    {
        $url = 'fil_search=' . $request->fil_search . '&content_cat_id=' . $request->content_cat_id;
        return Redirect::to('content?' . $url);
    }
}
