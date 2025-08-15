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
            @can('create-teacher')
            <a href="{{route('teacher.create')}}" class="btn btn-success float-end mt-3">Add new Teacher</a>
            @endcan
            <h5 class="card-title">All Teachers</h5>
            
            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  <th>Id</th>
                  <th>image</th>
                  <th>name</th>
                  <th>email</th>
                 
                  <th>gender</th>
                  <th>joining date</th>
                  <th>Action</th>

                  
                </tr>
              </thead>
              <tbody>
                @foreach($teachers as $key=> $teacher)
               
                <tr>
                  <td>{{$key+1}}</td>
										<td><img src="{{$teacher->url}}" width="60" height="40" alt=""></td>
                 
                 
                  <td>{{$teacher->name}}</td>
                  <td>{{$teacher->email}}</td>
                  <td>{{$teacher->gender}}</td>
                  <td>{{$teacher->date_of_joining}}</td>



                  <td>
                    @if(auth()->user()->hasRole('Admin')||auth()->user()->hasAnyPermission(['edit-teacher','show-teacher','delete-teacher']))
                    @can('edit-teacher')
                    <a href="{{route('teacher.edit',$teacher->id)}}" class="btn btn-primary">Edit</a>
                    @endcan
                    @can('show-teacher')
                    <a href="{{route('teacher.show',$teacher->id)}}" class="btn btn-warning">Show</a>
                    @endcan
                    @can('delete-teacher')
                    <a  href="{{route('teacher.destroy',$teacher->id)}}" class="btn btn-danger"  onclick="return myFunction();">delete</a>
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
  function hideMessage(message, delay) {
    setTimeout(function() {
      message.style.display = "none";
    }, delay);
  }
  const success_message = document.getElementById('success-message');
  hideMessage(success_message, 4000);
</script>
  @endsection