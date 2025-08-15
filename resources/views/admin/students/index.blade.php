@extends('admin.admin_dashboard')
@section('admin_content')


  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        @if($message = Session::get('success'))
        <div class="alert alert-success mt-2" id='success-message' role="alert">
            {{ $message }}
        </div>
        
        @endif
    
        <div class="card">
          <div class="card-body">
            @can('create-student')
            <a href="{{route('student.add')}}" class="btn btn-success float-end mt-3">Add new Student</a>
            @endcan
            <h5 class="card-title">All Students</h5>
            
            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  <th>Id</th>
                  <th>image</th>
                  <th>Name</th>
                  <th>father Name</th>
                  <th>email</th>
                  <th>class</th>
                 <th>Action</th>

                  
                </tr>
              </thead>
              <tbody>
                @foreach($students as $key=> $student)
                <tr>
                  <td>{{$key+1}}</td>
										<td><img src="{{$student->url}}" width="60" height="40" alt=""></td>
                 
                  <td>{{$student->name}}</td>
                  <td>{{$student->father_name}}</td>
                  
                  
                  <td>{{$student->email}}</td>
                  <td>{{$student['schoolclasses']['class_name']??'deleted'}}{{$student['schoolclasses']['section']??'deleted'}}</td>
                  
                 
                  <td>
                    @if(auth()->user()->hasRole('Admin')||auth()->user()->hasAnyPermission('edit-student','show-student','delete-student'))
                    @can('edit-student')
                    <a href="{{route('student.edit',$student->id)}}" class="btn btn-primary">Edit</a>
                    @endcan
                    @can('show-student')
                    <a href="{{route('student.show',$student->id)}}" class="btn btn-warning">Show</a>
                    @endcan
                    @can('delete-student')
                    <a  href="{{route('student.destroy',$student->id)}}" class="btn btn-danger"  onclick="return myFunction();">delete</a>
                    @endcan
                    @else
                    <h6>No Action Data</h6>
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
  <script>
    function myFunction() {
        if(!confirm("Are You Sure to delete this"))
        event.preventDefault();
    }
   </script>
      <script>
        function hideMessage(message,delay){
        
        setTimeout(function(){
        
        message.style.display="none";
        
        },delay)
        
        }
        const success_message=document.getElementById('success-message');
        hideMessage(success_message,3000)
        
           </script>
  @endsection