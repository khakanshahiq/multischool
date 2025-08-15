@extends('admin.admin_dashboard')
@section('admin_content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Add Class Timetable</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('ClassTimetable.update',$eidtClassTimeTable->id)}}>
              @csrf
              
          

             
              
            
           
            <div class="row mb-3">
                
                <label for="inputText" class="col-sm-2 col-form-label">Class</label>
                <div class="col-sm-10">
                  
                  <select class="form-select" aria-label="Default select example" name="class_id" value="{{ old('class_id') }}">
                    <option selected="" disabled>Select Class</option>
                    @foreach($classes as $class)
                    <option value="{{$class->id}}"{{$eidtClassTimeTable->id==$class->id?"selected":""}}>{{$class->class_name}}</option>
                    @endforeach
                    </select>
                  @error('class_id')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
          
              </div> 
              <div class="row mb-3">
                
                <label for="inputText" class="col-sm-2 col-form-label">Class</label>
                <div class="col-sm-10">
                  
                  <select class="form-select" aria-label="Default select example" name="subject_id" value="{{ old('class_id') }}">
                    <option selected="" disabled>Select Class</option>
                    @foreach($subjects as $subject)
                    <option value="{{$subject->id}}"{{$eidtClassTimeTable->id==$subject->id?"selected":""}}>{{$subject->subject_name}}</option>
                    @endforeach
                    </select>
                  @error('subject_id')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
          
              </div> 
              <div class="row mb-3">
                
                <label for="inputText" class="col-sm-2 col-form-label">Teachers</label>
                <div class="col-sm-10">
                  
                  <select class="form-select" aria-label="Default select example" name="teacher_id" value="{{ old('teacher_id') }}">
                    <option selected="" disabled>Select Teacher</option>
                    @foreach($teachers as $teacher)
                    <option value="{{$teacher->id}}"{{$eidtClassTimeTable->id==$teacher->id?"selected":""}}>{{$teacher->teacher_name}}</option>
                    @endforeach
                    </select>
                  @error('subject_id')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
          
              </div> 
              <div class="row mb-3">
                
                <label for="inputText" class="col-sm-2 col-form-label">Week days</label>
                <div class="col-sm-10">
                  
                  <select class="form-select" aria-label="Default select example" name="day" value="{{ old('day') }}">
                    <option selected="" disabled>Select Day</option>
                    
                    <option value="monday"{{$eidtClassTimeTable->day=='monday'?"selected":""}}>Monday</option>
                    <option value="tuesday"{{$eidtClassTimeTable->day=='tuesday'?"selected":""}}>Tuesday</option>
                    <option value="wedenesday" {{$eidtClassTimeTable->day=='wedenesday'?"selected":""}}>Wedenesday</option>
                    <option value="thursday" {{$eidtClassTimeTable->day=='thurday'?"selected":""}}>Thursday</option>
                    <option value="friday"{{$eidtClassTimeTable->day=='friday'?"selected":""}}>Friday</option>
                    <option value="saturday" {{$eidtClassTimeTable->day=='saturday'?"selected":""}}>Saturday</option>
                  </select>
                    
                  @error('day')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
          
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Start Time</label>
                <div class="col-sm-10">
                    <input type="time" class="form-control" name="start_time" value="{{ \Carbon\Carbon::parse($eidtClassTimeTable->start_time)->format('H:i') }}">
                    @error('start_time')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">End Time</label>
                <div class="col-sm-10">
                  <input type="time" class="form-control" name="end_time" 
                  value="{{ \Carbon\Carbon::parse($eidtClassTimeTable->end_time)->format('H:i') }}" >
                  @error('end_time')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
            </div>
            
            
            
                <div class="row mb-3">
                
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-primary mt-5" value="Add Classtime">
                  
                </div>
              </div>

            </form><!-- End General Form Elements -->

          </div>
        </div>

      </div>

     
    </div>
  </section>
  @endsection