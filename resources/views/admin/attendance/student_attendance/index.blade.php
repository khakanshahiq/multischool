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
                    @can('create-attendance')
                    <!-- Button trigger modal -->
                    @if(Auth::user()->hasRole('Teacher'))
                    <button type="button" class="btn btn-success float-end mt-3" data-bs-toggle="modal"
                        data-bs-target="#addAttendanceModal">
                        Add new Attendance
                    </button>
                    @endif
                    @endcan
                    <h5 class="card-title">Students Attendance</h5>

                    <!-- Table with stripped rows -->
                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Date</th>
                                <th>Student Name</th>
                                <th>Class</th>
                                <th>Attendance Status</th>
                            </tr>
                        </thead>
                        <tbody>
                          @foreach($stuAttendences as $key=> $attend)
                          <tr>
                            <td>{{$key+1}}</td>

                            <td>{{$attend->attendance_date}}</td>
                            <td>{{ $attend['students']['name'] ?? 'Student deleted' }}</td>
                            <td>{{ $attend->schoolclasses->class_name ?? 'Class deleted' }} - {{ $attend->schoolclasses->section ?? 'Section deleted' }}</td>
                            @if($attend->attendence_type=="present")
                            <td> <span class="btn btn-success">{{$attend->attendence_type}}</span></td>
                            
                            @elseif($attend->attendence_type=="absent")
                            <td> <span class="btn btn-danger">{{$attend->attendence_type}}</span></td>
                            @else
                            <td> <span class="btn btn-warning">{{$attend->attendence_type}}</span></td>

                            @endif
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

<!-- Add Attendance Modal -->
<div class="modal fade" id="addAttendanceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add new Attendance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form id="student_attendance">
              <div class="form-group">
                <div class="row">
                  <label for="attendance_date" class="col-md-4 text-right">Attendance Date<span class="text-danger">*</span></label>
                  <div class="col-md-8">
                    <input type="date" class="form-control" name="attendance_date" id="attendance_date">
                  </div>
                </div>
              </div>
              <!-- Table to display students -->
              <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Class</th>
                        <th>Attendance Status</th>
                       
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $key => $student)
                    <tr>
                       <td>{{$student->name}}
                        
                      </td>
                       <td>{{$student->class_id}}
                        
                      </td>
                       <td>
                        <input type="hidden" name="student_id[]" value="{{$student->id}}">
                        <input type="hidden" name="class_id[]" value="{{$student->class_id}}">
                        <label for=""><input type="radio" value="present" class="saveAttendance" id={{$student->id}} name="attendence_type[{{$student->id}}]">present</label>
                        <label for=""><input type="radio" value="absent" class="saveAttendance" id={{$student->id}} name="attendence_type[{{$student->id}}]">absent</label>
                        <label for=""><input type="radio" value="leave" class="saveAttendance" id={{$student->id}} name="attendence_type[{{$student->id}}]">leave</label>

                          
                     </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
              <!-- End of table -->
          </div>
          
            <div class="modal-footer">
              <input type="hidden" name="action" id="action" class="btn btn-success" value="Add">
              <button type="submit" id="button_action" class="btn btn-success">Add</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </form>
        </div>
    </div>
</div>
<!-- End Add Attendance Modal -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function(){
        $('#button_action').click(function(e){
            e.preventDefault();
            
            // Serialize the form data
            var formData = $('#student_attendance').serialize();

            // Send an AJAX request
            $.ajax({
                url: '{{ route("studentattendance.store") }}',
                type: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response){
                    $('#message').html('<div class="alert alert-success">' + response.message + '</div>');
                    location.reload(); // Refresh the page after successful submission
                },
                error: function(xhr){
                    $('#message').html('<div class="alert alert-danger">' + xhr.responseJSON.error + '</div>');
                    $('.show').hide()
                  }
            });
        });
    });
</script>

  
@endsection
