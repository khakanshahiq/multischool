<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Assignclass;
use App\Models\Teacherassignclass;
use App\Models\Assignsubject;
use App\Models\Schoolclass;
use Illuminate\Support\Facades\Validator;


use App\Models\User;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;
use Auth;

class AttendanceController extends Controller
{
    
public function index(){
    
 $user=Auth::user();
if ($user->hasRole("Admin")) {
   
    $stuAttendences = Attendance::whereHas('schoolclasses', function ($query) use ($user) {
        $query->where('user_id', $user->id);
    })->get();
}
else if($user->hasRole("Teacher")){

    $stuAttendences=Attendance::where('teacher_id',$user->id)->get();   
}
else{
    return redirect()->back();

}
    $user=Auth::user();
    if($user->hasRole("Admin")){
    $students = User::
    whereHas('roles', function ($query) {
        $query->where('name', 'Student');
    })->orderBy('class_id',"asc")->get();
}
else if ($user->hasRole('Teacher')) {
$teacher=auth()->user();
$assignClass=Teacherassignclass::where('teacher_id', $teacher->id)->first();

if($assignClass){
$students = User::where('class_id', $assignClass->class_id)
                    ->whereHas('roles', function ($query) {
                        $query->where('name', 'Student');
                    })->get();

}
else{
    return redirect()->back();

}

}

return view('admin.attendance.student_attendance.index',compact('stuAttendences','students'));
}
public function create(){
   

    // dd($schoolclasses);
    // $students=User::where('class_id',$schoolclasses->id)->get();
    $user=Auth::user();
    if($user->hasRole("Admin")){
    $students = User::
    whereHas('roles', function ($query) {
        $query->where('name', 'Student');
    })->orderBy('class_id',"asc")->get();
}
else if ($user->hasRole('Teacher')) {
    // Get the teacher's class
   
    $teacher=auth()->user();

$assignClass=Teacherassignclass::where('teacher_id', $teacher->id)->first();
// dd($assignClass->class_id);

// $teacher=Auth::User()->class_id;
if($assignClass){

$students = User::where('class_id', $assignClass->class_id)
                    ->whereHas('roles', function ($query) {
                        $query->where('name', 'Student');
                    })->get();

}
else{
    return redirect()->back();

}

}
return view('admin.attendance.student_attendance.create',compact('students'));
}

public function store(Request $request)
{
    // Validate input data
    $validator = Validator::make($request->all(), [
        'attendance_date' => 'required',
        'student_id' => 'required|array', // Ensure student_id is an array
        'class_id' => 'required|array', // Ensure class_id is an array
        'attendence_type.*' => 'required|in:present,absent,leave', // Update the field name to 'attendence_type.*' for array validation
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()->first()], 422);
    }

    // Check if attendance already marked for any student
    foreach ($request->student_id as $index => $studentId) {
        $alreadyMark = Attendance::where('student_id', $studentId)
            ->where('attendance_date', $request->attendance_date)
            ->first();

        if ($alreadyMark) {
            return response()->json(['error' => 'Attendance already marked'], 400);
        }
    }

    // Save new attendance records
    foreach ($request->student_id as $index => $studentId) {
        $stuAttendance = new Attendance;
        $stuAttendance->class_id = $request->class_id[$index];
        $stuAttendance->attendance_date = $request->attendance_date;
        $stuAttendance->student_id = $studentId;
        $stuAttendance->attendence_type = $request->attendence_type[$studentId]; // Access the attendence_type using studentId
        $stuAttendance->teacher_id = Auth::user()->id;
        $stuAttendance->save();
    }

    return response()->json(['message' => 'Attendance successfully saved'], 200);
}


}
