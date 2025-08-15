<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Auth;
class PermissionController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:create-permission|show-permission|edit-permission|delete-permission', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-permission', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-permission', ['only' => ['edit', 'update']]);
        $this->middleware('permission:show-permission', ['only' => ['show']]);
        $this->middleware('permission:delete-permission', ['only' => ['destroy']]);
    }
    public function index(){
if(auth::user()->hasRole("Admin")||  auth()->user()->hasAnyPermission(['create-permission', 'edit-permission','show-permission', 'delete-permission'])){


 $permissions=Permission::all();

return view('permission.index',compact('permissions'));
}
else{
return redirect()->back();

}

    }

    public function create(){
        if(auth::user()->hasRole("Admin")||auth()->user()->hasPermissionTo('create-permission')){
return view('permission.create');

}
else{
return redirect()->back();

}
    }

    public function store(Request $request){

        $request->validate([
            'name' => 'required|unique:permissions|max:255',
            
        ]);
        $permission = Permission::create([
        'name' => $request->name,
    
    
    
    ]);

    return redirect()->route('permission.index');


    }

    public function edit($id){
        if(auth::user()->hasRole("Admin") ||auth()->user()->hasPermissionTo('edit-permission')){
        $permissions=Permission::find($id);
        return view('permission.edit',compact('permissions'));
        }
        
        else{
            return redirect()->back();
            
            } 
        }
    public function update(Request $request,$id){

        $check=Permission::where('name',$request->name)->where('id','!=',$id)->first();
        if($check){
            return redirect()->back()->withErrors(['name' => 'This permission name is already taken']);
            

        }
$permission=Permission::findOrFail($id)->update([

    'name' => $request->name,
]);
return redirect()->route('permission.index')
            ->withSuccess('permission is updated successfully.');

}
public function destroy($id){
    $user = auth()->user();
    
    if (!$user->hasRole('Admin')) {
        abort(403, 'Unauthorized.');
       
    }
    Permission::findOrFail($id)->delete();
    
    return redirect()->route('permission.index')
                ->withSuccess('permission is updated successfully.');
    }
          
    public function show($id){
        if(auth::user()->hasRole("Admin") ||auth()->user()->hasPermissionTo('show-permission')){
        $permissions=Permission::where('id',$id)->get();
        return view('permission.show',compact('permissions'));

    }
        
    else{
        return redirect()->back();
        
        } 
        
        }

}
