@extends('admin.admin_dashboard')
@section('admin_content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Add Assignment</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('assigment.update',$editAssignment->id)}} enctype='multipart/form-data'>
              @csrf
             
              <div class="row mb-3">
                <div class="col-sm-4">
                    <label for="inputText" class="col-sm-2 col-form-label">Date</label>
                  
                    
                            <div class="form-check">
                                <input class="form-control" type="date" min="{{ date('Y-m-d') }}" value="{{$editAssignment->assign_date}}" name="assign_date">
                            </div>
                       
                     
                    </div>
                    @error('assign_date')
                    <div class="text-danger">{{ $message }}</div>
                   @enderror
                </div>
            
             <div class="row mb-3">
                    <label for="inputText" class="col-sm-2 col-form-label">Description</label>
                    <div class="col-sm-10">
                      <textarea class="form-control" style="height: 100px" name="description">{{$editAssignment->description}}</textarea>
                      @error('description')
                      <div class="text-danger">{{ $message }}</div>
                      @enderror
                    </div>
                </div>  
                <div class="row mb-3">
                    <label for="inputText" class="col-sm-2 col-form-label">Document</label>
                    <div class="col-sm-10">
                      <input type="file" class="form-control" name="document" accept="image/*">
                      <input type="hidden" name="old_image" value="{{$editAssignment->document}}">
                      @error('document')
                      <div class="text-danger">{{ $message }}</div>
                      @enderror
                    </div>
              
                  </div>
                  <div class="row mb-3">
                   
                    <div class="col-sm-10" style="margin-left:200px;">
                     <img src="{{!empty($editAssignment->document)?url('upload/assignment_image/'.$editAssignment->document):"no image"}}" width="150" height="150" alt="">
                    </div>
              
                  </div>
                 <div class="row mb-3">
                
                <div class="col-sm-10"> 
                    <input type="submit" class="btn btn-primary mt-5" value="Update Assignment">
                  
                </div>
              </div>

            </form><!-- End General Form Elements -->

          </div>
        </div>

      </div>

     
    </div>
  </section>
  @endsection