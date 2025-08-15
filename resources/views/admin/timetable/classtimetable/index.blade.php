@extends('admin.admin_dashboard')
@section('admin_content')


  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            @can('create-teacher')
            <a href="{{route('ClassTimetable.add')}}" class="btn btn-success float-end mt-3">Add new Classtimetable</a>
            @endcan
            <h5 class="card-title">All Teachers</h5>
            
            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  <th>Id</th>
                  <th>class</th>
                  <th>subject</th>
                  <th>Teacher</th>

                  <th>day</th>
                  <th>start Time</th>
                  <th>End time</th>
                  
                  <th>Action</th>

                  
                </tr>
              </thead>
              <tbody>
                @foreach($classtimetables as $key=> $classtime)
                <tr>
                  <td>{{$key+1}}</td>
				 <td>{{$classtime['schoolclasses']['class_name']??'class deleted'}}</td>
                  <td>{{$classtime['subjects']['subject_name']??'class deleted'}}</td>
                  <td>{{$classtime['teachers']['teacher_name']??"teacher deleted"}}</td>
                  <td>{{$classtime->day}}</td>
                  <td>{{ \Carbon\Carbon::parse($classtime->start_time)->format('h:i:s A') }}</td>
                  <td>{{ \Carbon\Carbon::parse($classtime->end_time)->format('h:i:s A') }}</td>
                  

                    <td>
                    @can('edit-teacher')
                    <a href="{{route('ClassTimetable.edit',$classtime->id)}}" class="btn btn-primary">Edit</a>
                    @endcan
                    @can('show-teacher')
                    <a href="{{route('ClassTimetable.show',$classtime->id)}}" class="btn btn-warning">Show</a>
                    @endcan
                    @can('delete-teacher')
                    <a  href="{{route('ClassTimetable.delete',$classtime->id)}}" class="btn btn-danger"  onclick="return myFunction();">delete</a>
                    @endcan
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
  @endsection