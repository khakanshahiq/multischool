@extends('admin.admin_dashboard')
@section('admin_content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Edit AssignSubject</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('assignclass.update',$editAssignClass->id)}} >
              @csrf
             
              
              <div class="row mb-3">
                <div class="col-sm-10">
                    <label for="inputText" class="col-sm-2 col-form-label">Teacher</label>
                  
                    <div class="row">
                        @foreach($teachers as $teacher)
                        <div class="col-sm-2"> <!-- Adjust the column size as needed -->
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                 value="{{$teacher->id}}"{{$teacher->id==$editAssignClass->teacher_id?'checked':''}} name="teacher_id">{{$teacher->name}}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @error('teacher_id')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
             
              <div class="row mb-3">
                <div class="col-sm-10">
                    <label for="inputText" class="col-sm-2 col-form-label">Assign Class</label>
                  
                    <div class="row">
                        @foreach($classes as $class)
                        <div class="col-sm-2"> <!-- Adjust the column size as needed -->
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                 value="{{$class->id}}"{{$class->id==$editAssignClass->class_id?'checked':''}} name="class_id">{{$class->class_name}}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @error('class_id')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                 
                
                
              <div class="row mb-3">
                
                <div class="col-sm-10">
                    <label for="inputText" class="col-sm-2 col-form-label">Assign Subject</label><br>
                  <div class="row">
                    @foreach($subjects as $subject)
                    <div class="col-sm-2"> <!-- Adjust the column size as needed -->
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="{{ $subject->id }}"
                                {{ $subject->id==$editAssignClass->subject_id?'checked':''}} name="subject_id[]">
                            {{ $subject->subject_name }}
                        </div>
                    </div>
                @endforeach
            </div>
            @error('subject_id')
            <div class="text-danger">{{ $message }}</div>
            @enderror    
                    
                    </div>
                </div>
                
             
                <div class="row mb-3">
                
                    <label for="inputText" class="col-sm-2 col-form-label">Select Status</label>
                    <div class="col-sm-10">
                      
                      <select class="form-select" aria-label="Default select example" name="status" value="{{ old('class') }}">
                        <option selected="" disabled>Select Status</option>
                        
                        <option value="active"{{$editAssignClass->status=='active'?'selected':''}}>Active</option>
                        <option value="inactive" {{$editAssignClass->status=='inactive'?'selected':''}}>Inactive</option>

                        
                      </select>
                      @error('status')
                      <div class="text-danger">{{ $message }}</div>
                      @enderror
                    </div>
              
                  </div> 
           
          
           


            
           

              <div class="row mb-3">
                
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-primary mt-5" value="Update Assignsubject">
                  
                </div>
              </div>

            </form><!-- End General Form Elements -->

          </div>
        </div>

      </div>

     
    </div>
  </section>
  @endsection