<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assignsubject;
use App\Models\Assignclass;
use App\Models\Schoolclass;
use App\Models\User;


use App\Models\Subject;
use Auth;


class AssignclassController extends Controller
{
    public function __construct() 
    {
        $this->middleware('auth');
        $this->middleware('permission:create-assignclass|edit-assignclass|show-assignclass|delete-assignclass', ['only' => ['index','show']]);
        $this->middleware('permission:create-assignclass', ['only' => ['create','store']]);
        $this->middleware('permission:edit-assignclass', ['only' => ['edit','update']]);
        $this->middleware('permission:delete-assignclass', ['only' => ['destroy']]);
    }
    public function index(){
        if (auth()->user()->hasRole('Admin') ||auth()->user()->hasAnyPermission(['create-assignclass','edit-assignclass','show-assignclass','delete-assignclass'])) {
        
        $admin_id=auth()->id();
        $assignClass=Assignclass::where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id)->get();
        return view('admin.assignclass.index',compact('assignClass'));
        }
        else{
            abort(403, 'Unauthorized action.');
        }
        }
        public function create(){
            if (auth()->user()->hasRole('Admin') ||auth()->user()->hasPermissionTo('edit-assignclass')) {
           
            $user=Auth::user();
            $user_id=auth()->user()->id;
        $classes=Schoolclass::where('user_id',$user_id)->orWhere('user_id',auth()->user()->admin_id)->get();
        $subjects=Subject::where('user_id',$user_id)->orWhere('user_id',auth()->user()->admin_id)->get();
        $teachers=User::where(function($query) use($user_id){
            $query->where('admin_id',$user_id)->orWhere('admin_id',auth()->user()->admin_id);

        })->whereHas('roles',function($query){

         $query->where('name','Teacher');   

        })->get();

        
        return view('admin.assignclass.create',compact('classes','subjects','teachers'));
        
    }
    else{
        abort(403, 'Unauthorized action.');

    }
        
        }
        public function store(Request $request) {
            
        // // dd($request->all());
        // dd($request->all);
        $validated = $request->validate([
            'teacher_id' => 'required',
            'class_id' => 'required',
            'subject_id' => 'required',

            'status' => 'required',
        
           
            ]);
            // $user_id = Auth::user()->id;
            $user_id=auth()->user()->hasRole("Admin")?auth()->user()->id:auth()->user()->admin_id;
            $check = Assignclass::where('teacher_id', $request->teacher_id)->
            where('class_id', $request->class_id)
             ->where('subject_id', $request->subject_id)->where('user_id', $user_id)
             ->first();
         
         if ($check) {
         return redirect()->back()->withErrors(['subject_id' => 'subject  already assign to teacher.'])->withInput();
         }
                $teacherId = $request->teacher_id;
                $classId = $request->class_id;
                $subjectIds = $request->subject_id; 
                foreach ($subjectIds as $subjectId) {
                $data = new Assignclass;
                $data->teacher_id =$teacherId;

                $data->class_id = $classId;
                $data->subject_id = $subjectId;
                
                $data->user_id =$user_id;
        
        
                $data->status = $request->status;
        
                $data->save();
            }
        
            return redirect()->route('assignclass.view')->with('success', 'class assigned successfully');
        }
        
        public function edit($id){
            if (auth()->user()->hasRole('Admin') ||auth()->user()->hasPermissionTo('edit-assignclass')) {
            
            $user=Auth::user()->id;
            $classes=Schoolclass::where('user_id',$user)->orWhere('user_id',auth()->user()->admin_id)->get();
            $subjects=Subject::where('user_id',$user)->orWhere('user_id',auth()->user()->admin_id)->get();
            $teachers=User::where(function($query) use($user){

                $query->where('admin_id',$user)->orWhere('admin_id',auth()->user()->admin_id);

            })->whereHas('roles',function($query){

                $query->where('name','Teacher');   
       
               })->get();
            //    $admin_id=auth()->id();
       
        $editAssignClass=Assignclass::where('user_id',$user)->orWhere('user_id',auth()->user()->admin_id)->where('id',$id)->first();
        if(!$editAssignClass){

            return redirect()->back();
        }
        
        return view('admin.assignclass.edit',compact('editAssignClass','classes','subjects','teachers'));
    }
    else{
        abort(403, 'Unauthorized action.');
    }
        }
        
        
        
        
        public function update(Request $request,$id){
            $validated = $request->validate([
                'teacher_id' => 'required',
                'class_id' => 'required',
                'subject_id' => 'required',
    
                'status' => 'required',
            
               
                ]);
            

            $user_id=auth()->user()->hasRole("Admin")?auth()->user()->id:auth()->user()->admin_id;
            $check = Assignclass::where('teacher_id', $request->teacher_id)->
            where('class_id', $request->class_id)
             ->where('subject_id', $request->subject_id)
             ->where('user_id', $user_id)->where('id','!=',$id)
             ->first();
         
         if ($check) {
         return redirect()->back()->withErrors(['subject_id' => 'subject  already assign to teacher.'])->withInput();
         }
         
    $existingAssignment = Assignclass::where('class_id', $request->class_id)
    ->where('subject_id', $request->subject_id)
    ->where('user_id', $user_id)
    ->where('id', '!=', $id)
    ->first();

if ($existingAssignment && $existingAssignment->teacher_id !== $request->teacher_id) {
return redirect()->back()->withErrors(['subject_id' => 'Subject already assigned to another teacher for this class.'])->withInput();
}
           
            $teacherId = $request->teacher_id;
             
            $classId = $request->class_id;
            $subjectIds = $request->subject_id; 
        
            
          
            foreach ($subjectIds as $subjectId) {
                $data =Assignclass::find($id);
                $data->teacher_id = $teacherId;
                $data->class_id = $classId;
                $data->subject_id = $subjectId;
                $data->status = $request->status;
                 $data->save();
            }
        
            return redirect()->route('assignclass.view')->with('success', 'class assigned updated successfully');
        
        
        
        }
        public function show($id){
            $admin_id=auth()->id();
            if (auth()->user()->hasRole('Admin')||auth()->user()->hasPermissionTo('show-assignclass')) {
            
        $details=Assignclass::where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id)->where('id',$id)->first();

             
           
          
          return view('admin.assignclass.show',compact('details'));
            }else{
          abort(403, 'Unauthorized action.');
        }
          
          
          }
        
        public function delete($id){
            if (auth()->user()->hasRole('Admin')||auth()->user()->hasPermissionTo('show-assignclass')) {
            
            $admin_id=auth()->id();
            Assignclass::where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id)->where('id',$id)->delete();
        
            return redirect()->route('assignclass.view')->with('success', 'class assigned deleted successfully');
            }
            else{
            abort(403, 'Unauthorized action.');
            }
        }


}
