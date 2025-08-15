@extends('admin.admin_dashboard')
@section('admin_content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Add Class Timetable</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('ClassTimetable.store')}}>
              @csrf
              
          

             
              
            
           
            <div class="row mb-3">
                
                <label for="inputText" class="col-sm-2 col-form-label">Class</label>
                <div class="col-sm-10">
                  
                  <select class="form-select" aria-label="Default select example" name="class_id" value="{{ old('class_id') }}">
                    <option selected="" disabled>Select Class</option>
                    @foreach($classes as $class)
                    <option value="{{$class->id}}">{{$class->class_name}}</option>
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
                    <option value="{{$subject->id}}">{{$subject->subject_name}}</option>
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
                    <option value="{{$teacher->id}}">{{$teacher->teacher_name}}</option>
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
                    
                    <option value="monday">Monday</option>
                    <option value="tuesday">Tuesday</option>
                    <option value="wedenesday">Wedenesday</option>
                    <option value="thursday">Yhursday</option>
                    <option value="friday">Friday</option>
                    <option value="saturday">Saturday</option>
                  </select>
                    
                  @error('day')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
          
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Start Time</label>
                <div class="col-sm-10">
                  <input type="time" class="form-control" name="start_time" value="{{ old('start_time') }}">
                  @error('start_time')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">End Time</label>
                <div class="col-sm-10">
                  <input type="time" class="form-control" name="end_time" value="{{ old('end_time') }}">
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