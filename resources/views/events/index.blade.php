@extends('admin.admin_dashboard')
@section('admin_content')
@if(session('success'))
<div  id="success-message" class="alert alert-success">{{session('success')}}</div>
@endif
<div class="card">
    
    <div class="card-header">Manage Events</div>
    <div class="card-body">
      
        @can('create-user')
        <a href="{{ route('event.create') }}" class="btn btn-success btn-sm my-2 float-end "><i class="bi bi-plus-circle"></i> Add New Event</a>
     @endcan
     <br><br><br>
     <div class="table-responsive">
        <table class="table datatable">
            <thead>
                <tr>
                <th scope="col">S.no</th>
                <th scope="col">Start Date</th>
                <th scope="col">End Date</th>
                <th scope="col">Image</th>
                <th scope="col">Name</th>

                <th scope="col">Description</th>
                
                <th scope="col">Action</th>

              
                </tr>
            </thead>
            <tbody>
                 
                    
                 @foreach ($events as $key=> $event)
                <tr>
                    <th scope="row">{{ $key+1 }}</th>
                    <td>{{ $event->start_date }}</td>
                    <td>{{ $event->end_date }}</td>
                    <td>
                    <img src="{{ $event->url }}" alt="" width="50" height="30">
                    </td>

                    <td>{{ $event->event_name }}</td>
                    
                    <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        <span title="{{ $event->description }}">{{ $event->description }}</span>
                    </td>
                    
                      
                    
                    <td>
                       
                        <a href="{{route('event.edit',$event->id)}}" class="btn btn-primary">Edit</a>
                        
                        
                        <a href="{{route('event.show',$event->id)}}" class="btn btn-warning">Show</a>
                       
                 
                        <a  href="{{route('event.destroy',$event->id)}}" class="btn btn-danger"  onclick="return myFunction();">delete</a>
                        
                      </td>
                </tr>
                @endforeach
              
            </tbody>
        </table>

      

    </div>
</div>

<script>
    function myFunction() {
        if(!confirm("Are You Sure to delete this"))
        event.preventDefault();
    }
   </script>
<script>
function hideMessage(messageElement, delay) {
    setTimeout(function() {
        messageElement.style.display = 'none';
    }, delay);
}

// Example usage
var errorMessage = document.getElementById('success-message');
hideMessage(errorMessage, 2000); 

</script>
@endsection