<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Project;
use Session;
use File;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{

    private $controller = 'Project';

    public function index(Request $request)
    {

        //get array for searching datalist option
        $nameArr = Project::select('title')->orderBy('id', 'asc')->get();

        //passing param for custom function
        $qpArr = $request->all();

        $searchText = $request->fil_search;

        //get data
        $targetArr = Project::select('*')->orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        return view('project.index')->with(compact('qpArr', 'targetArr', 'nameArr'));
    }

    public function create(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('project.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        //use for back default page after operation
        $pageNumber = $qpArr['filter'];

        $rules = array(
            'title' => 'required|unique:projects',
            'project_url' => 'required',
            'login_url' => 'required',
            'login_guard' => 'required',
            'success_redirect_url' => 'required',
            'table_name' => 'required',
            'username_column' => 'required',
            'order_id' => 'required|not_in:0'
        );

        if (!empty($request->file('photo'))) {
            $rules['photo'] = 'max:2048|mimes:jpeg,jpg,png,gif,bmp';
        }

        $attributes = [
            'title' => 'Title',
            'project_url' => 'Project URL',
            'login_url' => 'Login URL',
            'login_guard' => 'Login Guard',
            'success_redirect_url' => 'Success Redirect URL',
            'table_name' => 'Table Name',
            'username_column' => 'Username Column',
            'photo' => 'Photo',
            'order_id' => 'Order',
        ];

        $message = [];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return redirect('project/create' . $pageNumber)
                ->withInput($request->except('upload_file'))
                ->withErrors($validator);
        }


        // Photo upload
        $photo = $request->file('photo');
        if (!empty($photo)) {
            // Generate a unique file name
            $photoName = uniqid() . "_" . $request->title . "." . $photo->getClientOriginalExtension();

            // Move the photo to the desired directory
            $photo->move('public/uploads/project/', $photoName);

            // Save the full path of the image
            $photoPath = 'public/uploads/project/' . $photoName;
        }

        $target = new Project;
        $target->title = $request->title;
        $target->slug = Str::slug($request->title);
        $target->project_url = $request->project_url;
        $target->login_url = $request->login_url;
        $target->login_guard = $request->login_guard;
        $target->success_redirect_url = $request->success_redirect_url;
        $target->table_name = $request->table_name;
        $target->username_column = $request->username_column;
        $target->order = $request->order_id;
        $target->status = $request->status;
        $target->photo = $photoPath ?? null;

        if ($target->save()) {
            Helper::insertOrder($this->controller, $request->order_id, $target->id);
            Session::flash('success', $request->title . __('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return redirect('project');
        } else {
            Session::flash('error', $request->title . __('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return redirect('project/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id)
    {
        //passing param for custom function
        $qpArr = $request->all();

        //get id wise data
        $target = Project::find($id);
        if (empty($target)) {
            Session::flash('error', __('english.INVALID_DATA_ID'));
            return redirect('user');
        }
        $orderList = array('0' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);

        return view('project.edit')->with(compact('qpArr', 'target', 'orderList'));
    }

    public function update(Request $request, $id)
    {
        $target = Project::find($id);
        $presentOrder = $target->order;
        //begin back same page after update
        $qpArr = $request->all();

        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $rules = array(
            'title' => 'required|unique:projects,title,' . $id,
            'project_url' => 'required',
            'login_url' => 'required',
            'login_guard' => 'required',
            'success_redirect_url' => 'required',
            'table_name' => 'required',
            'username_column' => 'required',
            'order_id' => 'required|not_in:0'
        );

        if (!empty($request->file('photo'))) {
            $rules['photo'] = 'max:2048|mimes:jpeg,jpg,png,gif,bmp';
        }

        $attributes = [
            'title' => 'Title',
            'project_url' => 'Project URL',
            'login_url' => 'Login URL',
            'login_guard' => 'Login Guard',
            'success_redirect_url' => 'Success Redirect URL',
            'table_name' => 'Table Name',
            'username_column' => 'Username Column',
            'photo' => 'Photo',
            'order_id' => 'Order',
        ];

        $message = [];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return redirect('project/' . $id . '/edit' . $pageNumber)
                ->withInput($request->all)
                ->withErrors($validator);
        }


        //photo upload
        $photo = $request->file('photo');
        $prevImgName = $target->photo;
        if (!empty($photo)) {
            //delete previous image
            if (File::exists($prevImgName)) {
                if (File::delete($prevImgName));
            }

            $photoName = uniqid() . "_" . $request->title . "." . $photo->getClientOriginalExtension();
            $photo->move('public/uploads/project/', $photoName);

            // Save the full path of the image
            $photoPath = 'public/uploads/project/' . $photoName;
        }

        if (empty($request->photo)) {
            //delete previous image
            if (File::exists($prevImgName)) {
                if (File::delete($prevImgName));
            }
        }

        $target->title = $request->title;
        $target->slug = Str::slug($request->title);
        $target->project_url = $request->project_url;
        $target->login_url = $request->login_url;
        $target->login_guard = $request->login_guard;
        $target->success_redirect_url = $request->success_redirect_url;
        $target->table_name = $request->table_name;
        $target->username_column = $request->username_column;
        $target->status = $request->status;

        if (!empty($request->order_id)) {
            $target->order = $request->order_id;
        }

        $target->photo = !empty($photoPath) ? $photoPath : $request->photo;

        if ($target->save()) {
            Helper::updateOrder($this->controller, $request->order_id, $target->id, $presentOrder);
            Session::flash('success', $request->title . __('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return redirect('project' . $pageNumber);
        } else {
            Session::flash('error', $request->title . __('english.COULD_NOT_BE_UPDATED'));
            return redirect('project/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request,  $id)
    {

        $target = Project::find($id);
        $qpArr = $request->all();

        $pageNumber = $qpArr['filter'];
        if (empty($target)) {
            Session::flash('error', __('english.INVALID_DATA_ID'));
        }

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        $dependencyArr = ['MemberToProject' => 'project_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('project' . $pageNumber);
            }
        }


        if ($target->delete()) {
            Helper::deleteOrder($this->controller, $target->order);
            //delete data related file

            $photoName = $target->photo;
            if (!empty($photoName)) {
                // Delete previous photo
                if (File::exists($photoName)) {
                    File::delete($photoName);
                }
            }

            Session::flash('error', $target->title . __('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', $target->title . __('english.COULD_NOT_BE_DELETED'));
        }
        return redirect('project' . $pageNumber);
    }
}
