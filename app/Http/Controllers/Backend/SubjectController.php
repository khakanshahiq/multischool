<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use Auth;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:create-subject|show-subject|edit-subject|delete-subject', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-subject', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-subject', ['only' => ['edit', 'update']]);
        $this->middleware('permission:show-subject', ['only' => ['show-subject']]);
        $this->middleware('permission:delete-subject', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        if (auth()->user()->hasRole('Admin') || auth()->user()->hasAnyPermission('create-subject', 'edit-subject', 'delete-subject')) {


            $subjects = Subject::where('user_id', auth()->id())->orWhere('user_id',auth()->user()->admin_id)->get();
            return view('admin.subject.index', compact('subjects'));
        } else {

            abort(403, 'Unauthorized action.');
        }

    }

    public function create()
    {
        if (auth()->user()->hasRole('Admin') || auth()->user()->hasPermissionTo('create-subject')) {
            
        
        return view('admin.subject.create');
    }
    else{

        abort(403, 'Unauthorized action.');
    }

    }
    public function store(Request $request)
    {


        $validated = $request->validate([
            'subject_name' => 'required',

        ]);
        $user_id = Auth::user()->id;
        $check = Subject::where('subject_name', $request->subject_name)->where('user_id', $user_id)->first();

        if ($check) {
            return redirect()->back()->withErrors(['subject_name' => 'subject name already exists']);

        }

        Subject::create([

            'subject_name' => $request->subject_name,
            'user_id' => Auth::user()->id,
        ]);

        return redirect()->route('schoolsubject.view')->withSuccess('subject added successfull');

    }
    public function edit($id)
    {
        if (auth()->user()->hasRole('Admin') ||auth()->user()->hasPermissionTo('edit-subject')) {
        $admin_id = Auth()->id();
        $editSubject=Subject::where(function($query) use ($admin_id){

            $query->where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id);

        })->where('id',$id)->first();

        if (!$editSubject) {
            return redirect()->back();

        }
      
        return view('admin.subject.edit', compact('editSubject'));
    }
    else{
        abort(403, 'Unauthorized action.');

    }

    }
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'subject_name' => 'required',
            

        ]);
        $user_id = Auth::user()->hasRole('Admin')?auth()->user()->id:auth()->user()->admin_id;

        
        $check = Subject::where('subject_name', $request->subject_name)
                        ->where('user_id', $user_id)
                        ->where('id', '!=', $id)
                        ->first();
    
        if ($check) {
            return redirect()->back()->withErrors(['subject_name' => 'Subject name already exists']);
        }

        Subject::findOrFail($id)->update([

            'subject_name' => $request->subject_name,
            
           
        ]);
        return redirect()->route('schoolsubject.view')->withSuccess('subject updated successfull');

    }
    public function show($id)
    {
        if (auth()->user()->hasRole('Admin') ||auth()->user()->hasPermissionTo
        ('show-subject')) {
            
      
        $admin_id = auth()->id();
        $details = Subject::where(function($query) use ($admin_id){
            $query->where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id);

            
        })->where('id',$id)->first();
          
        return view('admin.subject.show', compact('details'));
    }
        else{

            abort(403, 'Unauthorized action.');
        }

    }
    public function delete($id)
    {
        if (auth()->user()->hasRole('Admin') || auth()->user()->hasPermissionTo('delete-subject')) {
            
        
        $admin_id = auth()->id();

       
        $student=Subject::where(function($query) use ($admin_id){

            $query->where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id);

        })->where('id',$id)->first();
        $student->delete();
        return redirect()->route('schoolsubject.view')->withSuccess('subject deleted successfull');
    }
    else{
        abort(403, 'Unauthorized action.');
    }


    }


}
