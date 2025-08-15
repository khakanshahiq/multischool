@extends('admin.admin_dashboard')
@section('admin_content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Add Assignment</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('assigment.student.submit')}} enctype='multipart/form-data'>
              @csrf
             
              <div class="row mb-3">
                <div class="col-sm-4">
                    <label for="inputText" class="col-sm-3 col-form-label">Assign Date</label>
                  
                    
                            <div class="form-check">
                                <input class="form-control" type="date" value="{{$editAssignment->assign_date}}" min="{{ date('Y-m-d') }}" name="assign_date">
                            </div>
                       
                     
                    </div>
                    @error('assign_date')
                    <div class="text-danger">{{ $message }}</div>
                   @enderror
                </div>
             
                <div class="row mb-3">
                    <div class="col-sm-5">
                        <label for="inputText" class="col-sm-2 col-form-label">Submit Date</label>
                      
                        
                                <div class="form-check">
                                    <input class="form-control" type="date" min="{{ date('Y-m-d') }}" name="submit_date">
                                </div>
                           
                         
                        </div>
                        @error('submit_date')
                        <div class="text-danger">{{ $message }}</div>
                       @enderror
                    </div>
                    
                    <div class="row mb-3">
                      <div class="col-sm-10">
                          <label for="inputText" class="col-sm-3 col-form-label">Teacher</label>
                        
                          <div class="row">
                              @foreach( $teachers as $teacher)
                              <div class="col-sm-5"> <!-- Adjust the column size as needed -->
                                  <div class="form-check">
                                      <input class="form-check-input" type="checkbox" 
                                      value="{{$teacher->id}}"{{$teacher->id==$editAssignment->teacher_id?"checked":""}} name="teacher_id">
                                      {{$teacher->name}} 
                              </div>
                              @endforeach
                          </div>
                          @error('teacher_id')
                          <div class="text-danger">{{ $message }}</div>
                         @enderror
                      </div> 
             
              <div class="row mb-3">
                <div class="col-sm-10">
                    <label for="inputText" class="col-sm-3 col-form-label">Class</label>
                  
                    <div class="row">
                        @foreach($classes as $class)
                        <div class="col-sm-4"> <!-- Adjust the column size as needed -->
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                value="{{$class->id}}"{{$class->id==$editAssignment->class_id?"checked":""}} name="class_id">
                                {{$class->class_name}} - {{$class->section}}
                        </div>
                        @endforeach
                    </div>
                    @error('class_id')
                    <div class="text-danger">{{ $message }}</div>
                   @enderror
                </div>
                 
                
                
              <div class="row mb-3">
                
                <div class="col-sm-10">
                    <label for="inputText" class="col-sm-2 col-form-label">Subject</label><br>
                  
                    <div class="row">
                        @foreach($subjects as $subject)
                        <div class="col-sm-4"> <!-- Adjust the column size as needed -->
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="{{$subject->id}}" {{$subject->id==$editAssignment->subject_id?"checked":""}} name="subject_id">
                                {{$subject->subject_name}}
                            </div>
                        </div>
                    @endforeach
                    
                    </div>
                    @error('subject_id')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Description</label>
                    <div class="col-sm-10">
                      <textarea class="form-control" style="height: 100px" name="description"></textarea>
                      @error('description')
                      <div class="text-danger">{{ $message }}</div>
                      @enderror
                    </div>
                </div>  
                <div class="row mb-3">
                    <label for="inputText" class="col-sm-2 col-form-label">Document</label>
                    <div class="col-sm-10">
                      <input type="file" class="form-control" name="document" accept="image/*">
                      @error('document')
                      <div class="text-danger">{{ $message }}</div>
                      @enderror
                    </div>
              
                  </div>
                  
                 
                <div class="row mb-3">
                
                    <label for="inputText" class="col-sm-2 col-form-label">Select Status</label>
                    <div class="col-sm-10">
                      
                      <select class="form-select" aria-label="Default select example" name="status" >
                        <option selected="" disabled>Select Status</option>
                        @if(Auth::user()->hasRole('Teacher'))
                        <option value="Assign">Assign Assignment</option>
                        @elseif(Auth::user()->hasRole('Student'))
                        <option value="submit">Submit Assignment</option>

                        @endif
                      </select>
                      @error('status')
                      <div class="text-danger">{{ $message }}</div>
                      @enderror
                    </div>
              
                  </div> 
           
                 
           


            
           

              <div class="row mb-3">
                
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-primary mt-5" value="Add Assignment">
                  
                </div>
              </div>

            </form><!-- End General Form Elements -->

          </div>
        </div>

      </div>

     
    </div>
  </section>
  @endsection