@extends('admin.admin_dashboard')
@section('admin_content')

<meta name="csrf-token" content="{{ csrf_token() }}">
  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        @if($message = Session::get('success'))
        <div class="alert alert-danger mt-2" role="alert">
            {{ $message }}
        </div>
        
        @endif
    
        <div class="card">

          <div class="card-body">
            <div id="message" class="text-danger"></div>
            <a href="{{route('studentattendance.view')}}" class="btn btn-success float-end mt-3">View Attendance</a>
            <h5 class="card-title">Students Attendance</h5>
            
            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  <th>Id</th>
                  <th>Date</th>
                  <th>Student Name</th>
                  <th>Class</th>
                <th>Mark Attendance</th>
                <th>Attendance Status</th>

                

                  
                </tr>
              </thead>
              <tbody>
                @foreach($students as $key=> $student)
                <tr>
                <td>{{$key+1}}</td>
                <td >{{date('d-m-Y')}}
                  <input type="hidden" id="attendance_date" value="{{date('d-m-Y')}}">
                </td>
				   <td>{{$student->name}}
            
          </td>
                <td>{{$student->class_id}}
                  <input type="hidden" id="class_id" value="{{$student->class_id}}">

                </td>
               
                <td>
                  <label for=""><input type="radio" value="present" class="saveAttendance" id={{$student->id}} name="attendence{{$student->id}}">present</label>
                  <label for=""><input type="radio" value="absent"  class="saveAttendance" id={{$student->id}}  name="attendence{{$student->id}}">absent</label>
                  <label for=""><input type="radio" value="leave"  class="saveAttendance" id={{$student->id}}  name="attendence{{$student->id}}">leave</label>
                  </td>
                  <td>
                    @php
                    $attendance = App\Models\Attendance::where('student_id', $student->id)->where('attendance_date', date('Y-m-d'))->first();
                    @endphp
                    @if($attendance)
                   <span class="text-success">{{$attendance->attendence_type}}
                    @else
                    <span class="text-danger">Not Marked</span>
                    @endif
                </td>
              
                  
                 
                
                </tr>
                @endforeach
               
              </tbody>
            </table>
            <!-- End Table with stripped rows -->

          </div>
        </div>

      </div>
    </div>
  </section>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <script>
    function myFunction() {
        if(!confirm("Are You Sure to delete this"))
        event.preventDefault();
    }
   </script>
   <script>

$(document).ready(function(){
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
$('.saveAttendance').change(function(e){

var student_id=$(this).attr('id');
var attendence_type=$(this).val();
// alert(attendance_type)
var attendance_date=$('#attendance_date').val();
var class_id=$('#class_id').val();


$.ajax({
url:"{{route('studentattendance.store')}}",
type:"POST",
data:{
student_id:student_id,
attendence_type:attendence_type,
attendance_date:attendance_date,
class_id:class_id,


},
dataType:'json',
success:function(data){
$('#message').append(data.message);
},
error:function(error){
alert(error.message)

}


})





})


})

   </script>
  @endsection