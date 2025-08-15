@extends('admin.admin_dashboard')
@section('admin_content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Add Teacher</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('teacher.store')}} enctype='multipart/form-data'>
              @csrf
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Teacher Name</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="name" value="{{ old('name') }}">
                  @error('name')
                  <div class="text-danger name-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="email" value="{{ old('email') }}">
                  @error('email')
                  <div class="text-danger email-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Password</label>
                <div class="col-sm-10">
                  <input type="password" class="form-control" name="password" value="{{ old('password') }}">
                  @error('password')
                  <div class="text-danger password-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Confirm Password</label>
                <div class="col-sm-10">
                  <input type="password" class="form-control" name="password_confirmation" value="{{ old('password_confirmation') }}">
                
                </div>
          
              </div>
              
                
              
              
            <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Gender</label>
                <div class="col-sm-10">
                    <div class="row">
                        {{-- col-1 --}}
                        <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender"  value="male" value="{{ old('gender') }}">
                        <label class="form-check-label" for="gridRadios1">
                        Male
                        </label>
                        
                      </div>
                    </div>
                    {{-- endcol-1 --}}
                     {{-- col-2 --}}
                    <div class="col-md-3">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender"  value="female">
                        <label class="form-check-label" for="gridRadios2">
                          Female 
                        </label>
                      </div>
                    </div>
                    {{-- end col2  --}}
                     </div>
                  @error('gender')
                  <div class="text-danger gender-error">{{ $message }}</div>
                  @enderror
                </div>
            </div> <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Date Of Birth</label>
                <div class="col-sm-10">
                  <input type="date" class="form-control" name="date_of_birth" value="{{ old('date_of_birth') }}">
                  @error('date_of_birth')
                  <div class="text-danger date_of_birth-error">{{ $message }}</div>
                  @enderror
                </div>
            </div> <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Date Of Joining</label>
                <div class="col-sm-10">
                  <input type="date" class="form-control" name="date_of_joining" value="{{ old('date_of_joining') }}" >
                  @error('date_of_joining')
                  <div class="text-danger date_of_joining-error">{{ $message }}</div>
                  @enderror
                </div>
            </div> 
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Phone Number</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}">
                  @error('phone_number')
                  <div class="text-danger phone_number-error">{{ $message }}</div>
                  @enderror
                </div>
            </div> 

           

            <div class="row mb-3">
                
                <label for="inputText" class="col-sm-2 col-form-label">Martial Status</label>
                <div class="col-sm-10">
                  
                  <select class="form-select" aria-label="Default select example" name="martial_status" value="{{ old('martial_status') }}">
                    <option selected="" disabled>Select Marial status</option>
                    
                    <option value="married">married</option>
                    <option value="unmarried">unmarried</option>

                    
                  </select>
                  @error('martial_status')
                  <div class="text-danger martial_status-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div> 
          
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Qualification</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="qualification" value="{{ old('qualification') }}">
                  @error('qualification')
                  <div class="text-danger qualification-error">{{ $message }}</div>
                  @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Work Experience</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="work_experience" value="{{ old('work_experience') }}">
                  @error('work_experience')
                  <div class="text-danger work_experience-error">{{ $message }}</div>
                  @enderror
                </div>
            </div>  

            <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Address</label>
                <div class="col-sm-10">
                  <textarea class="form-control" style="height: 100px"  name="address">{{ old('address') }}</textarea>
                  @error('address')
                  <div class="text-danger address-error">{{ $message }}</div>
                  @enderror
                </div>
            </div>  
             
            <div class="row mb-3">
              <label for="inputText" class="col-sm-2 col-form-label">Teacher Image</label>
              <div class="col-sm-10">
                <input type="file" class="form-control" name="profile_pic" accept="image/*">
                @error('profile_pic')
                <div class="text-danger profile_pic-error">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="mb-3 row">
             
             Add permission: <input type="checkbox" class="form-check-input" id="addSpecialPermission">


              <div  id="showPermissions" style="display: none;">
              <label for="roles" class="col-md-4 col-form-label text-md-end text-start">Permissions:</label>
              <div class="col-md-6 d-flex flex-wrap align-items-center">           
                  @forelse ($permissions as $permission)
                      {{-- @if ($role != 'Super Admin' || Auth::user()->hasRole('Super Admin')) --}}
                          <div class="form-check me-3 mb-2">
                              <input type="checkbox" class="form-check-input" id="role_{{ $permission }}" name="permissions[]" value="{{ $permission }}" {{ in_array($permission, old('permission') ?? []) ? 'checked' : '' }}>
                              <label class="form-check-label" for="role_{{ $permission }}">{{ $permission }}</label>
                          </div>
                      {{-- @endif --}}
                  @empty
                      No permission found.
                  @endforelse
                </div>
          
                  @if ($errors->has('permissions'))
                      <span class="text-danger">{{ $errors->first('permissions') }}</span>
                  @endif
              </div>
          </div>
          
            
            
                <div class="row mb-3">
                
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-primary mt-5" value="Add Teacher">
                  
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
   
   $('div.text-danger.name-error').hide();
   
   })
 
   $('input[name="email"]').on('input',function(){
   
   $('div.text-danger.email-error').hide();
   
   })
 
   $('input[name="password"]').on('input',function(){
   
   $('div.text-danger.password-error').hide();
   
   })
 
   $('input[name="gender"]').on('input',function(){
   
   $('div.text-danger.gender-error').hide();
   
   })
   $('input[name="date_of_birth"]').on('input',function(){
   
   $('div.text-danger.date_of_birth-error').hide();
   
   })
   $('input[name="date_of_joining"]').on('input',function(){
   
   $('div.text-danger.date_of_joining-error').hide();
   
   })
   $('input[name="date_of_joining"]').on('input',function(){
   
   $('div.text-danger.date_of_joining-error').hide();
   
   })
   $('input[name="phone_number"]').on('input',function(){
   
   $('div.text-danger.phone_number-error').hide();
   
   })
   $('select[name="martial_status"]').on('input',function(){
   
   $('div.text-danger.martial_status-error').hide();
   
   })
   $('input[name="qualification"]').on('input',function(){
   
   $('div.text-danger.qualification-error').hide();
   
   })
   $('input[name="work_experience"]').on('input',function(){
   
   $('div.text-danger.work_experience-error').hide();
   
   })
   $('textarea[name="address"]').on('input',function(){
   
   $('div.text-danger.address-error').hide();
   
   })
   $('input[name="profile_pic"]').on('input',function(){
   
   $('div.text-danger.profile_pic-error').hide();
   
   })

  }); 
   </script>
   <script>
    const addSpecialPermission=document.getElementById('addSpecialPermission');
   const showPermissions=document.getElementById('showPermissions');
   addSpecialPermission.addEventListener('change',function(){
   
if(this.checked){
 
  showPermissions.style.display='block'

}
else{
  showPermissions.style.display='none'

}


   })





   </script>
  @endsection