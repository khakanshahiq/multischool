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
            <a href="{{route('schoolsubject.add')}}" class="btn btn-success float-end mt-3">Add new Subjcet</a>
            <h5 class="card-title">All Subjects</h5>
            
            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  <th>Id</th>
                  <th>Subject Name</th>
                  <th>admin name</th>
                    <th>Action</th>

                  
                </tr>
              </thead>
              <tbody>
                @foreach($subjects as $key=> $subject)
                <tr>
                  <td>{{$key+1}}</td>

                  <td>{{$subject->subject_name}}</td>
                  

             
                  <td>{{$subject['users']['name']??'user deleted'}}</td>
                  <td>
                    @if(auth()->user()->hasRole('Admin')||auth()->user()->hasAnyPermission('edit-subject','show-subject','delete-subject'))
                    @can('edit-subject')
                    <a href="{{route('schoolsubject.edit',$subject->id)}}" class="btn btn-primary">Edit</a>
                    @endcan
                    @can('show-subject')
                    <a href="{{route('schoolsubject.show',$subject->id)}}" class="btn btn-warning">Show</a>
                    @endcan
                    @can('delete-subject')
                    <a href="{{route('schoolsubject.delete',$subject->id)}}" class="btn btn-danger"  onclick="return myFunction();">delete</a>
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