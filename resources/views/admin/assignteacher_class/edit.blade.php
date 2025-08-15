@extends('admin.admin_dashboard')
@section('admin_content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Add AssignClass</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('assignteacherclass.update',$editAssignTeacherClass->id)}} >
              @csrf
             
              
              <div class="row mb-3">
                <div class="col-sm-10">
                    <label for="inputText" class="col-sm-2 col-form-label">Teachers</label>
                  
                    <div class="row">
                        @foreach($teachers as $teacher)
                        <div class="col-sm-2"> <!-- Adjust the column size as needed -->
                            <div class="form-check">
                                <input class="form-check-input" type="radio" value="{{$teacher->id}}"
                                {{$editAssignTeacherClass->teacher_id==$teacher->id?"checked":""}} name="teacher_id">{{$teacher->name}}
                              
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
                                <input class="form-check-input" type="radio" value="{{$class->id}}"
                                {{$editAssignTeacherClass->class_id==$class->id?'checked':''}} name="class_id">{{$class->class_name}}{{$class->section}}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @error('class_id')
                    <div class="text-danger">{{ $message }}</div>
                   @enderror
                </div>
                 
                
                
           
                
             
                <div class="row mb-3">
                
                    <label for="inputText" class="col-sm-2 col-form-label">Select Status</label>
                    <div class="col-sm-10">
                      
                      <select class="form-select" aria-label="Default select example" name="status">
                        <option selected="" disabled>Select Status</option>
                        
                        <option value="active"{{$editAssignTeacherClass->status=='active'?'selected':""}}>Active</option>
                        <option value="inactive"{{$editAssignTeacherClass}} {{$editAssignTeacherClass->status=='inactive'?'selected':""}}>Inactive</option>

                        
                      </select>
                      @error('status')
                      <div class="text-danger">{{ $message }}</div>
                      @enderror
                    </div>
              
                  </div> 
                <div class="row mb-3">
                
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-primary mt-5" value="Add TeacherClass">
                  
                </div>
              </div>

            </form><!-- End General Form Elements -->

          </div>
        </div>

      </div>

     
    </div>
  </section>
  @endsection