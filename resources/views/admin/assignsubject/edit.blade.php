@extends('admin.admin_dashboard')
@section('admin_content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Edit AssignSubject</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('assignsubject.update',$editAssignSubject->id)}} >
              @csrf
             
              
             
             
              <div class="row mb-3">
                <div class="col-sm-10">
                    <label for="inputText" class="col-sm-2 col-form-label">Assign Class</label>
                  
                    <div class="row">
                        @foreach($classes as $class)
                        <div class="col-sm-2"> <!-- Adjust the column size as needed -->
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                 value="{{$class->id}}"{{$class->id==$editAssignSubject->class_id?'checked':''}} name="class_id">
                                 {{$class->class_name}}{{$class->section}}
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
                                {{ $subject->id==$editAssignSubject->subject_id?'checked':''}} name="subject_id[]">
                            {{ $subject->subject_name }}
                        </div>
                    </div>
                @endforeach
            </div>
            </div>
            @error('subject_id')
            <div class="text-danger">{{ $message }}</div>
            @enderror
                </div>
                
             
                <div class="row mb-3">
                
                    <label for="inputText" class="col-sm-2 col-form-label">Select Status</label>
                    <div class="col-sm-10">
                      
                      <select class="form-select" aria-label="Default select example" name="status" value="{{ old('class') }}">
                        <option selected="" disabled>Select Status</option>
                        
                        <option value="active"{{$editAssignSubject->status=='active'?'selected':''}}>Active</option>
                        <option value="inactive" {{$editAssignSubject->status=='inactive'?'selected':''}}>Inactive</option>

                        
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