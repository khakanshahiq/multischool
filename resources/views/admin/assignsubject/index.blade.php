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
            <a href="{{route('assignsubject.add')}}" class="btn btn-success float-end mt-3">Add new Assignsubject</a>
            <h5 class="card-title">All Subject Assign</h5>
            
            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  <th>Id</th>
                 
                  <th>Class</th>
                  <th>Subject</th>
                  <th>Admin</th>
                  
                 <th>Action</th>

                  
                </tr>
              </thead>
              <tbody>
                @foreach($assignSubjets as $key=> $item)
                <tr>
                  <td>{{$key+1}}</td>
										
                 
                  <td>{{$item['schoolclasses']['class_name']??'class deleted'}} </td>
                  <td>{{$item['subjects']['subject_name']??'subject deleted'}}</td>
                  
                  
                  <td>{{$item['users']['name']??'user deleted'}}</td>
                  
                  
                 
                  <td>
                    @if(auth()->user()->hasRole("Admin")|| auth()->user()->hasAnyPermission(['edit-assignsubject','show-assignsubject','delete-assignsubject']))
                    @can('edit-assignsubject')
                    <a href="{{route('assignsubject.edit',$item->id)}}" class="btn btn-primary">Edit</a>
                   @endcan
                   @can('show-assignsubject')
                    <a href="{{route('assignsubject.show',$item->id)}}" class="btn btn-warning">Show</a>
                    @endcan
                 
                    @can('delete-assignsubject')
                    <a  href="{{route('assignsubject.delete',$item->id)}}" class="btn btn-danger"  onclick="return myFunction();">delete</a>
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
function hideMessage(message){
setTimeout(function(){
message.style.display='none';


},3000);
}
const success_message=document.getElementById('success-message');
hideMessage(success_message)


   </script>
  @endsection