<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schoolclass;
use App\Models\User;
use Auth;

class SchoolclassController extends Controller
{
    public function __construct() 
    {
        $this->middleware('auth');
        $this->middleware('permission:create-class|edit-class|show-class|delete-class', ['only' => ['index','show']]);
        $this->middleware('permission:create-class', ['only' => ['create','store']]);
        $this->middleware('permission:edit-class', ['only' => ['edit','update']]);
        $this->middleware('permission:show-class', ['only' => ['show']]);
        $this->middleware('permission:delete-class', ['only' => ['destroy']]);
    }
public function index()
{
    
   
    if (auth()->user()->hasRole('Admin') 
    ||auth()->user()->hasAnyPermission(['create-class','edit-class','delete-class','show-class'])) {
        
    
    $user = auth()->user();
 $schoolclasses = Schoolclass::where('user_id', $user->id)->orWhere('user_id',$user->admin_id)->get();
    

    return view('admin.schoolclass.index', compact('schoolclasses'));
    }
    else{

        abort(403, 'Unauthorized action.');
    }
}


public function create(){
    if (auth()->user()->hasRole('Admin') ||auth()->user()->hasPermissionTo('create-class')) {
        
    
$users=User::all();
return view('admin.schoolclass.create',compact('users'));
    }
    else{

        abort(403, 'Unauthorized action.');
    }

}

public function store(Request $request){
    $validated = $request->validate([
        'class_name' => 'required|max:10',
        'section' => 'required',
    ]);
//  $user_id=Auth::user()->id;

$user_id = Auth()->user()->hasRole('Admin') ? auth()->user()->id : auth()->user()->admin_id;
// dd($user_id);
    $check = Schoolclass::where('class_name', $request->class_name)
    ->where('section', $request->section)->where('user_id', $user_id)
    ->first();

if ($check) {
return redirect()->back()->withErrors(['class_name' => 'class  already exists.'])->withInput();
}

    // $user_id=Auth::user()->id;
$class=new Schoolclass;
$class->class_name=$request->class_name;
$class->section=$request->section;
$class->user_id=$user_id;
$class->save();

return redirect()->route('schoolclass.view')->withSuccess('class created successfull');

}
public function edit($id){
    if (auth()->user()->hasRole('Admin')||auth()->user()->hasPermissionTo('edit-class')) {
       
    
    
    $user_id = auth()->user()->id;
    // $editClass = Schoolclass::where('user_id', $user_id)
    //     ->where('id', $id)->orWhere('user_id',Auth()->user()->admin_id)
    //     ->first();
    $editClass=Schoolclass::where(function($query) use ($user_id){
$query->where('user_id',$user_id)->orWhere('user_id',Auth()->user()->admin_id);

    })->where('id',$id)->first();

    if (!$editClass) {
        
        return redirect()->back(); 
    }
    return view('admin.schoolclass.edit',compact('editClass'));
    
}
else{
    abort(403, 'Unauthorized action.');
    

}


}
public function update(Request $request,$id){
    $validated = $request->validate([
        'class_name' => 'required|max:10',
        'section' => 'required',
    ]);
    $user_id = Auth()->user()->hasRole('Admin') ? auth()->user()->id : auth()->user()->admin_id;

    $check = Schoolclass::where('class_name', $request->class_name)
    ->where('section', $request->section)->where('user_id', $user_id)->where('id','!=',$id)
    ->first();

if ($check) {
return redirect()->back()->withErrors(['class_name' => 'class  already exists.'])->withInput();
}
    $class=Schoolclass::find($id);
    $class->class_name=$request->class_name;
    $class->section=$request->section;
    $class->save();

    return redirect()->route('schoolclass.view')->withSuccess('class updated successfull');



}
public function show($id){
    if (auth()->user()->hasRole('Admin') ||Auth()->user()->hasPermissionTo('show-class')) {
        
    
    $admin_id = auth()->id();
    $details=Schoolclass::where('user_id', $admin_id)->orWhere('user_id',Auth()->user()->admin_id)
    ->where('id', $id)
    ->first();
    $details=Schoolclass::where(function($query) use ($admin_id){
$query->where('user_id',$admin_id)->orWhere('user_id',auth()->user()->admin_id);


    })->where('id',$id)->first();

    // $details=Schoolclass::findOrFail($id);  
   
  
  return view('admin.schoolclass.show',compact('details'));
}
else{

    abort(403, 'Unauthorized action.');
}
  
}
public function delete($id){
    if (auth()->user()->hasRole('Admin') || Auth()->user()->hasPermissionTo('delete-class')) {
       
    
    $admin_id=auth()->id();
// $class=Schoolclass::where('user_id',$admin_id)->where('id',$id)
// ->orWhere('user_id',Auth()->user()->admin_id)->first();
$class=Schoolclass::where(function($query) use($admin_id){

    $query->where('user_id',$admin_id)->orWhere('user_id',Auth()->user()->admin_id);
})->where('id',$id)->first();
if(!$class){
return redirect()->back();

}
$class->delete();
return redirect()->route('schoolclass.view')->withSuccess('class deleted successfull');
    }
    else{

        abort(403, 'Unauthorized action.');
    }

}





}
