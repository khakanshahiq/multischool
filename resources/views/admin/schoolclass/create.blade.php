@extends('admin.admin_dashboard')
@section('admin_content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Add Class</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('schoolclass.store')}}>
              @csrf
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Class Name</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="class_name" value="{{ old('class_name') }}">
                  @error('class_name')
                  <div class="text-danger class_name-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Section</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="section" value="{{ old('section') }}">
                  @error('section')
                <div class="text-danger section-error">{{ $message }}</div>
                @enderror
                </div>
                
              </div>
           


            
           

              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Submit Button</label>
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-primary" value="Add Class">
                  
                </div>
              </div>

            </form><!-- End General Form Elements -->

          </div>
        </div>

      </div>

     
    </div>
  </section>
  <script>
    $(document).ready(function(){
  
   
   $('input[name="class_name"]').on('input',function(){
   
   $('div.text-danger.class_name-error').hide();
   
   })
   $('input[name="section"]').on('input',function(){
   
   $('div.text-danger.section-error').hide();
   
   })
  
   
  
   
    }); 
   </script>
  @endsection