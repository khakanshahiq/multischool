@extends('admin.admin_dashboard')
@section('admin_content')


  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        @if($message = Session::get('success'))
        <div class="alert alert-success mt-2" id="success-message"  role="alert">
            {{ $message }}
        </div>
        
        @endif
    
        <div class="card">
          <div class="card-body">
            <a href="{{route('assignteacherclass.add')}}" class="btn btn-success float-end mt-3">Add new TeacherClass</a>
            <h5 class="card-title">All Teacher Classes</h5>
            
            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  <th>Id</th>
                 
                  <th>Teacher</th>
                  <th>Class</th>

                 
                  <th>Admin</th>
                  
                 <th>Action</th>

                  
                </tr>
              </thead>
              <tbody>
                @foreach($assignTeacherClass as $key=> $item)
                <tr>
                  <td>{{$key+1}}</td>
										
                  <td>{{$item['teachers']['name']??'teacher deleted'}} </td>
                 
                  <td>{{ $item['schoolclasses']['class_name'] ?? 'class deleted' }} - {{ $item['schoolclasses']['section'] ?? 'section deleted' }}</td>

                 
                  <td>{{$item['users']['name']??'user deleted'}}</td>
                  
                  
                  
                 
                  <td>
                    @if(auth()->user()->hasRole("Admin") ||auth()->user()->hasAnyPermission(['edit-assignteacherclass','show-assignteacherclass','delete-assignteacherclass']))
                    @can('edit-assignteacherclass')
                    <a href="{{route('assignteacherclass.edit',$item->id)}}" class="btn btn-primary">Edit</a>
                    @endcan
                    @can('show-assignteacherclass')
                    <a href="{{route('assignteacherclass.show',$item->id)}}" class="btn btn-warning">Show</a>
                    @endcan
                    @can('delete-assignteacherclass')
                    <a  href="{{route('assignteacherclass.delete',$item->id)}}" class="btn btn-danger"  onclick="return myFunction();">delete</a>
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
      function hideMessage(message, delay) {
        setTimeout(function() {
          message.style.display = "none";
        }, delay);
      }
      const success_message = document.getElementById('success-message');
      hideMessage(success_message, 4000);
    </script>
  @endsection