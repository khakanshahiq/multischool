@extends('admin.admin_dashboard')
@section('admin_content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Edit Teacher</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('teacher.update',$editTeacher->id)}} enctype='multipart/form-data'>
              @csrf
              <input type="hidden" name="old_image" value={{$editTeacher->profile_pic}}>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Teacher Name</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="name" value="{{$editTeacher->name}}">
                  @error('name')
                  <div class="text-danger name-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="email" value="{{$editTeacher->email}}">
                  @error('email')
                  <div class="text-danger email-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
              <div class="row mb-3">
                <label for="password" class="col-sm-2 col-form-label">New Password</label>
                <div class="col-sm-10">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                    @error('password')
                        <span class="text-danger password-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <label for="password_confirmation" class="col-sm-2 col-form-label">Confirm Password</label>
                <div class="col-sm-10">
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                </div>
            </div>
            <div class="row mb-3">
                
              {{-- <label for="inputText" class="col-sm-2 col-form-label">Class</label>
              <div class="col-sm-10">
                
                <select class="form-select" aria-label="Default select example" name="class_id" value="{{ old('class_id') }}">
                  <option selected="" disabled>Select Class</option>
                  @foreach($schoolclasses as $class)
                  <option value="{{$class->id}}"{{$class->id==$editTeacher->class_id?"selected":""}}>{{$class->class_name}}{{$class->section}}</option>
                  
                  @endforeach
                  
                </select>
                @error('class_id')
                <div class="text-danger class_id-error">{{ $message }}</div>
                @enderror
              </div>
        
            </div>  --}}
              
            <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Gender</label>
                <div class="col-sm-10">
                    <div class="row">
                        {{-- col-1 --}}
                        <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" 
                         value="male" {{$editTeacher->gender=="male"?'checked':""}}>
                        <label class="form-check-label" for="gridRadios1">
                        Male
                        </label>
                        
                      </div>
                    </div>
                    {{-- endcol-1 --}}
                     {{-- col-2 --}}
                    <div class="col-md-3">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender"  
                        value="female"{{$editTeacher->gender=='female'?"checked":''}} >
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
                  <input type="date" class="form-control" name="date_of_birth" value="{{$editTeacher->date_of_birth}}">
                  @error('date_of_birth')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
            </div> <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Date Of Joining</label>
                <div class="col-sm-10">
                  <input type="date" class="form-control" name="date_of_joining"  value="{{$editTeacher->date_of_joining}}">
                  @error('date_of_joining')
                  <div class="text-danger date_of_joining-error">{{ $message }}</div>
                  @enderror
                </div>
            </div> 
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Phone Number</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="phone_number" value="{{$editTeacher->phone_number}}">
                  @error('phone_number')
                  <div class="text-danger phone_number-error">{{ $message }}</div>
                  @enderror
                </div>
            </div> 
            <div class="row mb-3">
                
                <label for="inputText" class="col-sm-2 col-form-label">Class</label>
                <div class="col-sm-10">
                  
                  <select class="form-select" aria-label="Default select example" name="martial_status" value="{{$editTeacher->martial_status}}">
                    <option selected="" disabled>Select Marial status</option>
                    
                    <option value="married" {{ $editTeacher->martial_status == 'married' ? 'selected' : '' }}>Married</option>
                    <option value="unmarried" {{ $editTeacher->martial_status == 'unmarried' ? 'selected' : '' }}>Unmarried</option>
                  </select>
                  @error('martial_status')
                  <div class="text-danger martial_status-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div> 
          
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Qualification</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="qualification" value="{{$editTeacher->qualification}}">
                  @error('qualification')
                  <div class="text-danger qualification-error">{{ $message }}</div>
                  @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Work Experience</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="work_experience" value="{{$editTeacher->work_experience}}">
                  @error('work_experience')
                  <div class="text-danger work_experience-error">{{ $message }}</div>
                  @enderror
                </div>
            </div>  

            <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Address</label>
                <div class="col-sm-10">
                  <textarea class="form-control" style="height: 100px" name="address">{{$editTeacher->address}}</textarea>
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
              <div class="row mb-3">
                
                <div class="col-sm-10 mt-4" style="margin-left:200px">
				<img src="{{$editTeacher->url}}" alt="Admin"  width="150px" height="150px">
                
                </div>
              </div>
             
              <div class="row mb-3">
              show Special Permissions:<input class="form-check-input" type="checkbox" id="editSpecialPermission">
                <div class="mt-5" id="showSpecialPermission" style="display: none">
                
                <div class="col-sm-10">
                  <div class="checkbox-container">
                    @foreach ($permissions as $permission)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="permission_{{ $permission->id }}"
                                   {{ in_array($permission->id, $rolePermissions ?? []) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission_{{ $permission->id }}">
                                {{ $permission->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
              </div>
                
              
                  @if ($errors->has('permissions'))
                 <span class="text-danger">{{ $errors->first('permissions') }}</span>
                    @endif
                </div>
              </div>

            
              
                <div class="row mb-3">
                
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-primary mt-5" value="Update Teacher">
                  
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
   $('select[name="class_id"]').on('input',function(){
   
   $('div.text-danger.class_id-error').hide();
   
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
const editSpecialPermission=document.getElementById('editSpecialPermission');
const showSpecialPermission=document.getElementById('showSpecialPermission');

editSpecialPermission.addEventListener('change',function(){
  if(this.checked){

 
  showSpecialPermission.style.display="block";
}
else{

  showSpecialPermission.style.display="none";


}

})


</script>

  @endsection