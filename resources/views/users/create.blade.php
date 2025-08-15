@extends('admin.admin_dashboard')
@section('admin_content')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Add User</h5>

            <!-- General Form Elements -->
            <form action="{{ route('users.store') }}" method="post"  autocomplete="off">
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
                <label for="inputText" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10">
                  <input type="email"   class="form-control @error('email') is-invalid @enderror" id="email" name="email"  value="" autocomplete="off">
                  
                  @if ($errors->has('email'))
                <span class="text-danger email-error">{{ $errors->first('email') }}</span>
                @endif
                </div>
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Password</label>
                <div class="col-sm-10">
                  <input type="password"  class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="off" >
                  
                  @if ($errors->has('password'))
                <span class="text-danger password-error">{{ $errors->first('password') }}</span>
                @endif
                </div>
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Confrim password</label>
                <div class="col-sm-10">
                  <input type="password"  class="form-control " id="password_confirmation" name="password_confirmation">
                  
                 
                </div>
              </div>
            
            
             


              {{-- <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Roles</label>
                <div class="col-sm-10">
                  <div class="row">
                      @if(Auth::user()->hasRole('Super Admin'))
                          <div class="col-md-4"> 
                              <div class="form-check">
                                  <input class="form-check-input" type="radio" name="roles" value="admin" id="role_admin"
                                      {{ old('roles') === 'admin' ? 'checked' : '' }}>
                                  <label class="form-check-label" for="role_admin">
                                      Admin
                                  </label>
                              </div>
                          </div>
                      @elseif (Auth::user()->hasRole('Admin'))
                          <div class="col-md-4"> 
                              <div class="form-check">
                                  <input class="form-check-input" type="radio" name="roles" value="teacher" id="role_teacher"
                                      {{ old('roles') === 'teacher' ? 'checked' : '' }}>
                                  <label class="form-check-label" for="role_teacher">
                                      Teacher
                                  </label>
                              </div>
                          </div>
                          <div class="col-md-4"> 
                              <div class="form-check">
                                  <input class="form-check-input" type="radio" name="roles" value="student" id="role_student"
                                      {{ old('roles') === 'student' ? 'checked' : '' }}>
                                  <label class="form-check-label" for="role_student">
                                      Student
                                  </label>
                              </div>
                          </div>
                      @endif
                  </div>
              
                  @if ($errors->has('roles'))
                      <span class="text-danger">{{ $errors->first('roles') }}</span>
                  @endif
              </div> --}}
              
              {{-- </div> --}}

              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Submit Button</label>
                <div class="col-sm-10">
                    <input type="submit" class=" btn btn-primary" value="Add User">
              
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
   $('input[name="email"]').on('input',function(){
   
   $('span.text-danger.email-error').hide();
   
   })
 
   $('input[name="password"]').on('input',function(){
   
   $('span.text-danger.password-error').hide();
   
   })
 
 
  
  
 

  }); 
   </script>
<script>
  window.onload = function() {
    document.getElementById('email').value = '';
    document.getElementById('password').value = '';
  };
</script>




@endsection