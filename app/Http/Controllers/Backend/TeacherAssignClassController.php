<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Schoolclass;
use App\Models\Teacherassignclass;
use Auth;
class TeacherAssignClassController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:create-assignteacherclass|edit-assignteacherclass|show-assignteacherclass|delete-assignteacherclass', ['only' => ['index','show']]);
        $this->middleware('permission:create-assignteacherclass', ['only' => ['create','store']]);
        $this->middleware('permission:edit-assignteacherclass', ['only' => ['edit','update']]);
        $this->middleware('permission:show-assignteacherclass', ['only' => ['show']]);
        $this->middleware('permission:delete-assignteacherclass', ['only' => ['destroy']]);
    }
 
public function index(){
    if (auth()->user()->hasRole('Admin') ||auth()->user()->hasAnyPermission(['create-assignteacherclass','edit-assignteacherclass','show-assignteacherclass','delete-assignteacherclass'])) {
   
    $user_id=auth()->user()->id;
$assignTeacherClass=Teacherassignclass::where('user_id',$user_id)->orWhere('user_id',auth()->user()->admin_id)->get();
return view('admin.assignteacher_class.index',compact('assignTeacherClass'));
    }
    else{
abort(403, 'Unauthorized action.');
}

}    
public function create(){
    if (auth()->user()->hasRole('Admin') || auth()->user()->hasPermissionTo('create-assignteacherclass')) {
   
    $user=Auth::user();
    $user_id=auth()->user()->id;
$classes=Schoolclass::where('user_id',$user_id)->orWhere('user_id',auth()->user()->admin_id)->get();

$teachers=User::where('admin_id',$user->id)->orWhere('admin_id',auth()->user()->admin_id)->whereHas('roles',function($query){

 $query->where('name','Teacher');   

})->get();


return view('admin.assignteacher_class.create',compact('classes','teachers'));
    }
    else{
abort(403, 'Unauthorized action.');
}

}
public function store(Request $request) {
     
    // dd($request->all);
    $user_id=Auth::user()->hasRole('Admin')?auth()->user()->id:auth()->user()->admin_id;
    // dd($user_id);
    $validated = $request->validate([
        'teacher_id' => 'required',
        'class_id' => 'required',
        'status' => 'required',
    
       
        ]);
        $check=Teacherassignclass::where('class_id',$request->class_id)
        ->where('user_id', $user_id)->orWhere('teacher_id',$request->teacher_id)->first();
        if ($check) {
            return redirect()->back()->withErrors(['class_id' => 'Teacher already assigned to this class or another class']);
        }
           
        Teacherassignclass::create([
            'teacher_id'=>$request->teacher_id,
            'class_id'=>$request->class_id,
            'user_id'=>$user_id,
            'status'=>$request->status,
            ]);   
         
    
        return redirect()->route('assignteacherclass.view')->with('success', 'teacher class assigned successfully');
    }
public function edit($id){
    if (auth()->user()->hasRole('Admin') ||auth()->user()->hasPermissionTo('edit-assignteacherclass')) {
    
    $user=Auth::user();
    $user_id=auth()->user()->id;
$classes=Schoolclass::where('user_id',$user_id)->orWhere('user_id',auth()->user()->admin_id)->get();

$teachers=User::where('admin_id',$user->id)->orWhere('admin_id',auth()->user()->admin_id)->whereHas('roles',function($query){

 $query->where('name','Teacher');   

})->get();

$editAssignTeacherClass=Teacherassignclass::where('user_id',$user_id)->orWhere('user_id',auth()->user()->admin_id)->where('id',$id)->first();
return view('admin.assignteacher_class.edit',compact('classes','teachers','editAssignTeacherClass'));
    }
    else{
    abort(403, 'Unauthorized action.');
}


}
public function update(Request $request,$id) {
     
    // dd($request->all);
    $user_id=Auth::user()->id;
    $validated = $request->validate([
        'teacher_id' => 'required',
        'class_id' => 'required',
        'status' => 'required',
    
       
        ]);
       
    $user_id=Auth::user()->hasRole('Admin')?auth()->user()->id:auth()->user()->admin_id;

    $check = Teacherassignclass::where('class_id', $request->class_id)
    ->where('user_id', $user_id)
    ->where('teacher_id', '!=', $request->teacher_id) 
    ->first();
    


if ($check) {
return redirect()->back()->withErrors(['class_id' => 'Teacher already assigned to this class or another class']);
}
           
           
        Teacherassignclass::findOrFail($id)->update([
            'teacher_id'=>$request->teacher_id,
            'class_id'=>$request->class_id,
           'status'=>$request->status,
            ]);   
         
    
        return redirect()->route('assignteacherclass.view')->with('success', 'teacher class assigned successfully');
    }

    public function show($id){
        if (auth()->user()->hasRole('Admin')||auth()->user()->hasPermissionTo('show-assignteacherclass')) {
        
        $admin_id = auth()->id();
        $details= Teacherassignclass::where(function($query) use ($admin_id){
            $query->where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id);

        })->where('id', $id)->first();
    return view('admin.assignteacher_class.show',compact('details'));
    }
      else{
      abort(403, 'Unauthorized action.');
    }
      
    }
    public function delete($id){
        if (auth()->user()->hasRole('Admin')||auth()->user()->hasPermissionTo('show-assignteacherclass')) {
       
        $admin_id=auth()->id();
    
    $student=Teacherassignclass::where(function($query) use ($admin_id){
        $query->where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin);
    })->where('id',$id)->first();
    $student->delete();
    return redirect()->route('assignteacherclass.view')->withSuccess('subject deleted successfull');
        }
        else{
    abort(403, 'Unauthorized action.');
}
    
    
    }



}
