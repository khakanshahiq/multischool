<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assignsubject;
use App\Models\Assignclass;
use App\Models\Schoolclass;
use App\Models\User;
use App\Models\Subject;
use App\Models\Assignassignment;
use Auth;
use Illuminate\Support\Facades\Validator;

class AssignassignementController extends Controller
{
  public function __construct() 
  {
      $this->middleware('auth');
      $this->middleware('permission:create-assignment|edit-assignment|delete-assignment', ['only' => ['index','show']]);
      $this->middleware('permission:create-assignment', ['only' => ['create','store']]);
      $this->middleware('permission:edit-assignment', ['only' => ['edit','update']]);
      $this->middleware('permission:delete-assignment', ['only' => ['destroy']]);
  }
  public function index(){
  //   if (!auth()->user()->hasRole('Teacher')) {
  //     abort(403, 'Unauthorized action.');
  // }
    $user = Auth::user();
    $user_id = $user->id;
    $assignments = "";
    
    if ($user->hasRole('Teacher')) {
        // If the user is a teacher, show all assignments
        $assignments = Assignassignment::where('status', 'assign')->where('teacher_id', $user_id)->get();
    } else if ($user->hasRole('Student')) {
        // If the user is a student, show assignments relevant to their class
        $class_id = $user->class_id;
        $assignments = Assignassignment::where('status', 'assign')
            ->where('class_id', $class_id)
            ->get();
    } else {
        // Redirect other users back
        return redirect()->back();
    }

    // Pass the assignments to the view
    return view('admin.teachers.assignassignment.index', compact('assignments'));
}

    public function create()
    {
      if (!auth()->user()->hasRole('Teacher')) {
        abort(403, 'Unauthorized action.');
    }
        $user = auth()->user();
        $assignments = Assignclass::where('teacher_id', $user->id)->get();
        $subjectIds = $assignments->pluck('subject_id')->all();
        $subjects = Subject::whereIn('id', $subjectIds)->get();
        $classes = Schoolclass::whereIn('id', $assignments->pluck('class_id'))->get();
    
        return view('admin.teachers.assignassignment.create', compact('classes', 'subjects'));
    }
    
  
  public function store(Request $request){
    
    $validator = Validator::make($request->all(), [
      'class_id' => 'required',
      'subject_id' => 'required',
      'assign_date' => 'required',
      'description' => 'required',
      'document' => 'required',
      'status' => 'required',
  ]);

      $validator->sometimes('assign_date', 'unique:assignassignments,assign_date,NULL,id,teacher_id,' . Auth::user()->id, function ($input) {
        return true;
    });

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }
    $filename = null;
    if($request->file('document')){
        $file=$request->file('document'); 
        $filename=date('ymdHi').$file->getClientOriginalName();
        $file->move(public_path('upload/assignment_image'),$filename);
        $data['document']=$filename;
 
     }
                Assignassignment::create([
                'class_id'=>$request->class_id,
                'subject_id'=>$request->subject_id,
                'teacher_id'=>Auth::user()->id,
                'assign_date'=>$request->assign_date,
                'description'=>$request->description,
                'document'=>$filename,
                'status'=>$request->status,
                ]);

return redirect()->route('assigment.view')->with('success','assignment assign successfull');

  }
public function edit($id){

// Get the authenticated user
if (!auth()->user()->hasRole('Teacher')) {
  abort(403, 'Unauthorized action.');
}
        
$user = auth()->user();
$teacher_id=auth()->id();
$assignments = Assignclass::where('teacher_id', $user->id)->get();
$subjectIds = $assignments->pluck('subject_id')->all();
$subjects = Subject::whereIn('id', $subjectIds)->get();
$classes = Schoolclass::whereIn('id', $assignments->pluck('class_id'))->get();

$editAssignment=Assignassignment::where('teacher_id',$teacher_id)->where('id',$id)->first();



return view('admin.teachers.assignassignment.edit', compact('classes', 'subjects','editAssignment'));


}
public function update(Request $request,$id){

    $filename = null;
    $old_image=$request->old_image;
    $update=Assignassignment::find($id);
    if($request->file('document')){
        $file=$request->file('document');
        @unlink(public_path('upload/assignment_image/'.$update->document)); 
        $filename=date('ymdHi').$file->getClientOriginalName();
        $file->move(public_path('upload/assignment_image'),$filename);
        $data['document']=$filename;
 
     }

     $update->assign_date=$request->assign_date;
     $update->description=$request->description;
     $update->document=$filename;
     $update->save();
     return redirect()->route('assigment.view')->with('success','assignment updated successfull');


}
public function show($id){
  $user = Auth::user();
  $user_id = $user->id;
  if ($user->hasRole('Teacher')) {
    // If the user is a teacher, show all assignments
    $details = Assignassignment::where('status', 'assign')->where('teacher_id', $user_id)->first();
} else if ($user->hasRole('Student')) {
    // If the user is a student, show assignments relevant to their class
    $class_id = $user->class_id;
    $details= Assignassignment::where('status', 'assign')
        ->where('class_id', $class_id)
        ->first();
} else {
    // Redirect other users back
    return redirect()->back();
}
  // $details=Assignassignment::findOrFail($id);  
 

return view('admin.teachers.assignassignment.show',compact('details'));



}

public function submit($id){
  $user = auth()->user();
    
  // Fetch all assignments where the teacher is assigned
  $assignments = User::where('class_id', $user->class_id)->get();

$editAssignment = Assignassignment::where('id', $id)->first();

  if ($editAssignment) {
      $subjectId = $editAssignment->subject_id;
      $subject = Subject::find($subjectId);
  
      
      $subjects = Subject::whereIn('id', [$subjectId])->get();
  
      // Proceed with your logic
  } else {
      
  }
 $teachers=User::whereHas('roles',function($query){
$query->where('name',"Teacher")->where('admin_id',auth()->user()->admin_id);

 })->get();
 
 

  $classes = Schoolclass::whereIn('id', $assignments->pluck('class_id'))->get();

  return view('admin.teachers.assignassignment.submit', compact('classes', 'subjects','editAssignment','teachers'));



}
public function submitAssignment(Request $request){
  $validator = Validator::make($request->all(), [
    'class_id' => 'required',
    'subject_id' => 'required',
    'teacher_id' => 'required',
    'submit_date' => 'required',
    'description' => 'required',
    'document' => 'required',
    'status' => 'required',
    // No need to include 'student_id' as it's auto-populated based on the authenticated user
]);

// Add a "sometimes" rule to ensure the submission date is unique for the student
$validator->sometimes('submit_date', 'unique:assignassignments,submit_date,NULL,id,student_id,' . auth()->id(), function ($input) {
    return true;
});

if ($validator->fails()) {
    return redirect()->back()->withErrors($validator)->withInput();
}
  $filename = null;
  if($request->file('document')){
      $file=$request->file('document'); 
      $filename=date('ymdHi').$file->getClientOriginalName();
      $file->move(public_path('upload/assignment_image'),$filename);
      $data['document']=$filename;

   }
              Assignassignment::create([
              'class_id'=>$request->class_id,
              'subject_id'=>$request->subject_id,
              'teacher_id'=>$request->teacher_id,
              'student_id'=>Auth::user()->id,
              'assign_date'=>$request->submit_date,
              'submit_date'=>$request->submit_date,
              'description'=>$request->description,
              'document'=>$filename,
              'status'=>$request->status,
              ]);

return redirect()->route('assigment.view')->with('success','assignment submited successfull');

}
public function submitAssignmentView(){
  if (!auth()->user()->hasRole('Teacher')) {
    abort(403, 'Unauthorized action.');
  }
  $teacher_id=Auth::user()->id;
  $assignments=Assignassignment::where('teacher_id',$teacher_id)->where('status','submit')->get();
  return view('admin.teachers.assignassignment.submit_view',compact('assignments'));

}
public function submitAssignmentShow($id){
  if (!auth()->user()->hasRole('Teacher')) {
    abort(403, 'Unauthorized action.');
  }
  $details=Assignassignment::where('teacher_id',Auth::user()->id)->where('id',$id)->first();  
 

return view('admin.teachers.assignassignment.show_submit_assignment',compact('details'));



}

}
