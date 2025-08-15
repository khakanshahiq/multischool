@extends('admin.admin_dashboard')
@section('admin_content')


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
            <a href="{{route('schoolfee.add')}}" class="btn btn-success float-end mt-3">Add new Fee</a>
            <h5 class="card-title">All Fees</h5>
            
            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                    <th>Id</th>
                  
                  <th>Class Name</th>
                  
                  <th>Admission Fee</th>
                  <th>Class Fee</th>
                  <th>User Name</th>


                  <th>Action</th>

                  
                </tr>
              </thead>
              <tbody>
                @foreach($fees as $key=> $item)
                <tr>
                  <td>{{$key+1}}</td>
                  <td>{{$item['schoolclasses']['class_name']??'class deleted'}}</td>
                  <td>{{$item->admission_fee}}</td>
                  <td>{{$item->class_fee}}</td>
                  <td>{{$item['users']['name']??'user deleted'}}</td>
                  <td>
                    <a href="{{route('schoolfee.edit',$item->id)}}" class="btn btn-primary">Edit</a>
                    <a href="{{route('schoolfee.show',$item->id)}}" class="btn btn-warning">Show</a>
                    
                    <a href="{{route('schoolfee.delete',$item->id)}}" class="btn btn-danger"  onclick="return myFunction();">delete</a>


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
  @endsection