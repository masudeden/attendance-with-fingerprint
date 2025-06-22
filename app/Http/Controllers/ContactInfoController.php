<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\ContactInfo;
use Session;
use Redirect;
use Auth;
use File;
use Input;
use PDF;
use URL;
use Helper;
use Illuminate\Http\Request;

class ContactInfoController extends Controller
{

    private $controller = 'ContactInfo';

    public function index(Request $request)
    {
        $qpArr = $request->all();

        $targetArr = ContactInfo::select('*')
            ->orderBy('contact_info.order', 'asc');

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/contact-info?page=' . $page);
        }

        return view('website.contactInfo.index')->with(compact('qpArr', 'targetArr'));
    }

    public function edit(Request $request, $id)
    {
        $qpArr = $request->all();

        $target = ContactInfo::find($id);

        if (empty($target)) {
            Session::flash('error', __('english.INVALID_DATA_ID'));
            return redirect('atAGlance');
        }

        return view('website.contactInfo.edit')->with(compact('qpArr', 'target'));
    }

    public function update(Request $request, $id)
    {

        $target = ContactInfo::find($id);

        $qpArr = $request->all();

        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $rules = [
            'email' => 'required',
            'website' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ];

        if (!empty($request->file('photo'))) {
            $rules['photo'] = 'max:2048|mimes:jpeg,jpg,png';
        }


        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect('/contact-info/' . $id . '/edit')
                ->withInput($request->all())
                ->withErrors($validator);
        }



        $target->email = $request->email;
        $target->website = $request->website;
        $target->phone = $request->phone;
        $target->hotline = $request->hotline;
        $target->address = $request->address;
        $target->google_emed = $request->google_emed;
        $target->status_id = '1';



        $photo = $request->file('photo');
        $prevImgName = 'public/uploads/signature/' . $target->photo;
        if (!empty($photo)) {
            //delete previous Image
            if (File::exists($prevImgName)) {
                File::delete($prevImgName);
            }

            $photoName = uniqid() . "_" . Auth::user()->id . "." . $photo->getClientOriginalExtension();
            $uploadSuccessImg = $photo->move('public/uploads/signature/', $photoName);
        }

        $target->photo = !empty($photoName) ? $photoName : $request->prev_photo;

        if ($target->save()) {
            Session::flash('success', __('english.CONTACT_HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return redirect('contact-info' . $pageNumber);
        } else {
            Session::flash('error', __('english.CONTACT_COULD_NOT_BE_UPDATED'));
            return redirect('contact-info/' . $id . '/edit' . $pageNumber);
        }
    }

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
