@extends('admin.admin_dashboard')
@section('admin_content')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Add Permission</h5>

            <!-- General Form Elements -->
            <form action="{{ route('permission.store') }}" method="post">
                @csrf
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Name</label>
                <div class="col-sm-10">
                  <input type="text"  class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}">
                  
                  @if ($errors->has('name'))
                <span class="text-danger name-error">{{ $errors->first('name') }}</span>
                @endif
                </div>
              </div>
            
             


             

              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Submit Button</label>
                <div class="col-sm-10">
                    <input type="submit" class=" btn btn-primary" value="Add Permission">
              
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
  
   
   $('input[name="name"]').on('input',function(){
   
   $('span.text-danger.name-error').hide();
   
   })
 
  
  
 

  }); 
   </script>


@endsection