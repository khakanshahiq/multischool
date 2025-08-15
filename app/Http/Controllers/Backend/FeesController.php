<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fee;
use App\Models\Schoolclass;
use Auth;


class FeesController extends Controller
{
    
public function index(){
   $user_id=Auth::user()->id;
$fees=Fee::where('id',$user_id)->orWhere('user_id',$user_id)->get();
return view('admin.fees.index',compact('fees'));


}

public function create(){

   $schoolClasses=SchoolClass::all()->unique('class_name'); 

return view('admin.fees.create',compact('schoolClasses'));


}

public function store(Request $request){

   $validated = $request->validate([
      'admission_fee' => 'required',
      'class_fee' => 'required',
      'class_id' => 'required',
      ]);

      Fee::create([

         'admission_fee'=>$request->admission_fee,
         'class_fee'=>$request->class_fee,
         'user_id'=>Auth::user()->id,

         'class_id'=>$request->class_id,
         ]);
return redirect()->route('schoolfee.view')->withSuccess('fees added successfull');


}
public function edit($id){
   $editFees=Fee::find($id);
   $schoolClasses=SchoolClass::all()->unique('class_name'); 
  
   return view('admin.fees.edit',compact('editFees','schoolClasses'));

}
public function update(request $request,$id){

Fee::findOrFail($id)->update([

   'admission_fee'=>$request->admission_fee,
   'class_fee'=>$request->class_fee,
   'class_id'=>$request->class_id,


]);
return redirect()->route('schoolfee.view')->withSuccess('fees updated successfull');


}

public function show($id){
$details=Fee::findOrFail($id);

   return view('admin.fees.show',compact('details'));

}
public function delete($id){

   Fee::findOrFail($id)->delete();
   return redirect()->route('schoolfee.view')->withSuccess('fees deleted successfull');



}


}
