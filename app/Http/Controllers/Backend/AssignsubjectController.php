<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assignsubject;
use App\Models\Schoolclass;
use App\Models\Subject;
use Auth;


class AssignsubjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:create-assignsubject|edit-assignsubject|show-assignsubject|delete-assignsubject', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-assignsubject', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-assignsubject', ['only' => ['edit', 'update']]);
        $this->middleware('permission:show-assignsubject', ['only' => ['show']]);
        $this->middleware('permission:delete-assignsubject', ['only' => ['destroy']]);
       
    }
    public function index()
    {
        if (
            auth()->user()->hasRole('Admin') || auth()->user()
                ->hasAnyPermission(['create-assignsubject', 'edit-assignsubject', 'delete-assignsubject','show-assignsubject'])
        ) {


            $admin_id = auth()->id();
            $assignSubjets = Assignsubject::where('user_id', $admin_id)->
            orWhere('user_id',auth()->user()->admin_id)->get();
            return view('admin.assignsubject.index', compact('assignSubjets'));
        } else {
            abort(403, 'Unauthorized action.');
        }

    }
    public function create()
    {
        if (auth()->user()->hasRole('Admin') ||auth()->user()->hasPermissionTo('create-assignsubject')) {
           
        
        $user_id = auth()->user()->id;
        $classes = Schoolclass::where('user_id', $user_id)->orWhere('user_id',auth()->user()->admin_id)->get();
        $subjects = Subject::where('user_id', $user_id)->orWhere('user_id',auth()->user()->admin_id)->get();

        return view('admin.assignsubject.create', compact('classes', 'subjects'));
        }
        else{

            abort(403, 'Unauthorized action.');
        }

    }
    public function store(Request $request)
    {

        // dd($request->all());
        $validated = $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
            'status' => 'required',


        ]);
        // $user_id = Auth::user()->id;
        $user_id=auth()->user()->hasRole('Admin')?auth()->user()->id:auth()->user()->admin_id;
        $check = Assignsubject::where('class_id', $request->class_id)
            ->where('subject_id', $request->subject_id)->where('user_id', $user_id)
            ->first();

        if ($check) {
            return redirect()->back()->withErrors(['subject_id' => 'subject  already assign.'])->withInput();
        }
        $classId = $request->class_id;
        $subjectIds = $request->subject_id;


        foreach ($subjectIds as $subjectId) {
            $data = new Assignsubject;
            $data->class_id = $classId;
            $data->subject_id = $subjectId;
            $data->user_id = $user_id;
            $data->status = $request->status;
            $data->save();
        }

        return redirect()->route('assignsubject.view')->with('success', 'Subjects assigned successfully');
    }

    public function edit($id)
    {
        if (auth()->user()->hasRole('Admin') || auth()->user()->hasPermissionTo('edit-assignsubject')) {
            $admin_id = auth()->id();
        $classes = Schoolclass::where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id)->get();
        $subjects = Subject::where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id)->get();
      
        $editAssignSubject = Assignsubject::where(
            function ($query) use ($admin_id){
              $query->where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id);

            })->where('id', $id)->first();
        
        if (!$editAssignSubject) {
            return redirect()->back();

        }

        return view('admin.assignsubject.edit', compact('editAssignSubject', 'classes', 'subjects'));
        
    }
    else{
        abort(403, 'Unauthorized action.');

    }
    }




    public function update(Request $request, $id)
    {
        $classId = $request->class_id;
        $subjectIds = $request->subject_id;
        $validated = $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
            'status' => 'required',


        ]);
        $user_id=auth()->user()->hasRole('Admin')?auth()->user()->id:auth()->user()->admin_id;
        $check = Assignsubject::where('class_id', $request->class_id)
            ->where('subject_id', $request->subject_id)->where('user_id', $user_id)->where('id','!=',$id)
            ->first();

        if ($check) {
            return redirect()->back()->withErrors(['subject_id' => 'subject  already assign.'])->withInput();
        }

        foreach ($subjectIds as $subjectId) {
            $data = Assignsubject::find($id);
            $data->class_id = $classId;
            $data->subject_id = $subjectId;

            // $data->user_id = Auth::user()->id;


            $data->status = $request->status;

            $data->save();
        }

        return redirect()->route('assignsubject.view')->with('success', 'Subjects assigned updated successfully');



    }
    public function show($id)
    {
        if (auth()->user()->hasRole('Admin') || auth()->user()->hasPermissionTo('show-assignsubject')) {
        
        $admin_id=auth()->user()->id;
        $details = Assignsubject::where(function($query) use($admin_id){

            $query->where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id);

        })->where('id',$id)->first();


        return view('admin.assignsubject.show', compact('details'));
    }
    else{
    abort(403, 'Unauthorized action.');
}


    }

    public function delete($id)
    {
        if(auth()->user()->hasRole('Admin')||auth()->user()->hasPermissionTo('delete-assignsubject')){
        $admin_id=auth()->user()->id;
        $assignSubject=Assignsubject::where(function($query) use($admin_id){
            $query->where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id);


        })->where('id',$id)->first();
        $assignSubject->delete();
        

        return redirect()->route('assignsubject.view')->with('success', 'Subjects assigned successfully');
    }
    else{
        abort(403, 'Unauthorized action.');

    }
    }

}
