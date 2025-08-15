@extends('admin.admin_dashboard')
@section('admin_content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">
        @if($message = Session::get('success'))
        <div class="alert alert-success mt-2" id="success-message" role="alert">
            {{ $message }}
        </div>
        @endif
    
        <div class="card">
          <div class="card-body">
            <a href="{{route('schoolclass.add')}}" class="btn btn-success float-end mt-3">Add new Class</a>
            <h5 class="card-title">All Classes</h5>
            
            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  <th>Id</th>
                  <th>Class Name</th>
                  <th>Section</th>
                  <th>admin name</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                 @forelse($schoolclasses as $key => $class)
                    <tr>
                      <td>{{$key + 1}}</td>
                      <td>{{$class->class_name}}</td>
                      <td>{{$class->section}}</td>
                      <td>{{$class['users']['name'] ?? 'user deleted'}}</td>
                      <td>
                        @if(auth()->user()->hasRole('Admin') ||auth()->user()->hasAnyPermission(['edit-class','show-class','delete-class']))
                        @can('edit-class')
                          <a href="{{route('schoolclass.edit', $class->id)}}" class="btn btn-primary">Edit</a>
                        @endcan
                        @can('show-class')
                          <a href="{{route('schoolclass.show', $class->id)}}" class="btn btn-warning">Show</a>
                        @endcan
                        @can('delete-class')
                          <a href="{{route('schoolclass.delete', $class->id)}}" class="btn btn-danger" onclick="return myFunction();">Delete</a>
                         @endcan
                         @else
                         <h6>No Action Data</h6>
                         @endif
                      </td>
                    </tr>
                @empty
                  <tr>
                    <td colspan="5">
                      <span class="text-danger">
                        <strong>No data Found!</strong>
                      </span>
                    </td>
                  </tr>
                @endforelse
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
