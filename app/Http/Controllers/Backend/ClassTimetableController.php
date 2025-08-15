<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Classtimetable;
use App\Models\Schoolclass;
use App\Models\Subject;
use App\Models\Teacher;


use Carbon\Carbon;

class ClassTimetableController extends Controller
{
 
 public function index(){
$classtimetables=Classtimetable::all();
return view('admin.timetable.classtimetable.index',compact('classtimetables'));

 }   
 public function create(){
    $classes=SchoolClass::all()->unique('class_name'); 
    $subjects=Subject::all(); 
    $teachers=Teacher::all(); 




    return view('admin.timetable.classtimetable.create',compact('classes','subjects','teachers'));
    
     }   
  public function store(Request $request){

    $validated = $request->validate([
        'class_id' => 'required',
        'subject_id' => 'required',
        'teacher_id' => 'required',
        'day' => 'required',
        'start_time' => 'required',
        'end_time' => 'required',

        
        ]);
        $startDateTime = Carbon::today()->format('Y-m-d') . ' ' . $request->start_time . ':00';
        $endDateTime = Carbon::today()->format('Y-m-d') . ' ' . $request->end_time . ':00';
            $data=new Classtimetable;
            $data->class_id=$request->class_id;
            $data->subject_id=$request->subject_id;
            $data->teacher_id=$request->teacher_id;$data->day=$request->day;
            $data->start_time=$startDateTime;
            $data->end_time=$endDateTime;
            $data->save();
return redirect()->route('ClassTimetable.view')->with('success','class timetable created');


  }  

public function edit($id){

$eidtClassTimeTable=Classtimetable::findOrFail($id);

    $classes=SchoolClass::all()->unique('class_name'); 
    $subjects=Subject::all(); 
    $teachers=Teacher::all(); 




    return view('admin.timetable.classtimetable.edit'
    ,compact('classes','subjects','teachers','eidtClassTimeTable'));
    

}
public function update(Request $request,$id){

  $validated = $request->validate([
      'class_id' => 'required',
      'subject_id' => 'required',
      'teacher_id' => 'required',
      'day' => 'required',
      'start_time' => 'required',
      'end_time' => 'required',

      
      ]);
      $startDateTime = Carbon::today()->format('Y-m-d') . ' ' . $request->start_time . ':00';
      $endDateTime = Carbon::today()->format('Y-m-d') . ' ' . $request->end_time . ':00';
      $data=Classtimetable::findOrFail($id);
          $data->class_id=$request->class_id;
          $data->subject_id=$request->subject_id;
          $data->teacher_id=$request->teacher_id;$data->day=$request->day;
          $data->start_time=$startDateTime;
          $data->end_time=$endDateTime;
          $data->save();
return redirect()->route('ClassTimetable.view')->with('success','class timetable updated');


}  

public function delete($id){

  $data=Classtimetable::findOrFail($id);
  $data->delete();

  return redirect()->route('ClassTimetable.view')->with('success','class timetable deleted');

}

}
