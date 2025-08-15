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
            @if(Auth::user()->hasRole('Student'))
            <a href="{{route('assigment.add')}}" class="btn btn-success float-end mt-3">Add Submit Assignment</a>
            @endif
            <h5 class="card-title">All Submit Assignment</h5>
            
            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  
                 
                  <th>Assign Date</th>
                  <th>Submit Date</th>

                  <th>Class</th>

                  <th>Subject</th>
                  <th>Description</th>
                  <th>Document</th>
                  <th>Status</th>
                  <th>Action</th>

                  
                </tr>
              </thead>
              <tbody>
                @foreach($assignments as $key=> $item)
                <tr>
                 
										
                  
                 <td>{{$item->assign_date}}</td>
                 <td>{{$item->submit_date}}</td>

                  <td>{{ $item['schoolclasses']['class_name'] ?? 'class deleted' }} - {{ $item['schoolclasses']['section'] ?? 'section deleted' }}</td>

                  <td>{{$item['subjects']['subject_name']??'subject deleted'}}</td>
                  <td>{{$item->description}}</td>
                  <td><img src="{{!empty($item->document)? url("upload/assignment_image/". $item->document):'no image'}}" width="60" height="40" alt=""></td>
                  <td> <span class="text text-primary">{{$item->status}} Assignmet</span></td>
                  <td>
                    {{-- <a href="{{route('assigment.edit',$item->id)}}" class="btn btn-primary">Edit</a> --}}
                    <a href="{{route('submit.assigment.show',$item->id)}}" class="btn btn-warning">Show</a>
                    @if(Auth::user()->hasRole('Student'))
                    <a  href="{{route('assigment.submit',$item->id)}}" class="btn btn-info">Submit</a>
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