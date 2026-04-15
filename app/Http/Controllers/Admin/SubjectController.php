<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubjectMdl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class SubjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('activeUser');
        $this->middleware('adminUser');
    }

    /*
    ===========================
    * INDEX
    ===========================
    */
    public function index(){
        $subjects = SubjectMdl::orderBy('id','DESC')->paginate(pageCount);

        $subjects_count = SubjectMdl::count();

        $list_title=__('general.All');

        return view('admin.subjects.index', compact('subjects','subjects_count','list_title'));
    }
    
    /*
    ===========================
    * CREATE
    ===========================
    */
    public function create(){
        return view('admin.subjects.create');
    }
    /*
    ===========================
    * STORE
    ===========================
    */
    public function store(Request $req){
        $valid = Validator::make($req->all(),[
            'name_ar'=>'required|unique:subjects,name_ar|string|min:3|regex:/^[؀-ۿ\s]+$/',
            'name_en'=>'required|unique:subjects,name_en|string|min:3|regex:/^[a-zA-Z\s]+$/',
        ],[
            'name_ar.required'=>__('general.Fild Is Required'),
            'name_ar.unique'=>__('general.Fild Is Already Exists'),
            'name_ar.string'=>__('general.Format Not Matching'),
            'name_ar.min'=>__('general.Value Too Short'),
            'name_ar.regex'=>__('general.Arbic Value Only'),
            
            'name_en.required'=>__('general.Fild Is Required'),
            'name_en.unique'=>__('general.Fild Is Already Exists'),
            'name_en.string'=>__('general.Format Not Matching'),
            'name_en.min'=>__('general.Value Too Short'),
            'name_en.regex'=>__('general.English Value Only'),
        ]);

        if ($valid->fails()) {
            return back()->withErrors($valid)->withInput($req->all());
        }

        //ADD RECORD
        try {
            SubjectMdl::create([
                'name_en'=>$req->name_en,
                'name_ar'=>$req->name_ar,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('error.404');
        }

        Alert()->success(__('general.File Added Successfully'));

        return redirect()->route('admin.subject.index');
    }
    /*
    ===========================
    * EDIT
    ===========================
    */
    public function edit($subject){

        try {
            $subject = SubjectMdl::find($subject);
        } catch (\Exception $e) {
            return redirect()->route('error.404');
        }
        
        return view('admin.subjects.edit', compact('subject'));
    }
    /*
    ===========================
    * UPDATE
    ===========================
    */
    public function update(Request $req){
        $valid = Validator::make($req->all(),[
            'subject_id'=>'required|integer|exists:subjects,id',
            'name_ar'=>'required|unique:subjects,name_ar,'.$req->subject_id.'|string|min:3|regex:/^[؀-ۿ\s]+$/',
            'name_en'=>'required|unique:subjects,name_en,'.$req->subject_id.'|string|min:3|regex:/^[a-zA-Z\s]+$/',
        ],[
            'subject_id.required'=>__('general.Fild Is Required'),
            'subject_id.integer'=>__('general.Format Not Matching'),
            'subject_id.exists'=>__('general.File Not Exists'),

            'name_ar.required'=>__('general.Fild Is Required'),
            'name_ar.unique'=>__('general.Fild Is Already Exists'),
            'name_ar.string'=>__('general.Format Not Matching'),
            'name_ar.min'=>__('general.Value Too Short'),
            'name_ar.regex'=>__('general.Arbic Value Only'),
            
            'name_en.required'=>__('general.Fild Is Required'),
            'name_en.unique'=>__('general.Fild Is Already Exists'),
            'name_en.string'=>__('general.Format Not Matching'),
            'name_en.min'=>__('general.Value Too Short'),
            'name_en.regex'=>__('general.English Value Only'),
        ]); 

        if ($valid->fails()) {
            return back()->withErrors($valid)->withInput($req->all());
        }

        try {
            $subject = SubjectMdl::findOrFail($req->subject_id);
        } catch (\Exception $e) {
            return redirect()->route('error.404');
        }

        //UPDATE RECORD
        $subject->name_en = $req->name_en;
        $subject->name_ar = $req->name_ar;
        $subject->save();

        Alert()->success(__('general.File Updated Successfully'));
        return back();
    }
    /*
    ===========================
    * INDEX
    ===========================
    */
}
