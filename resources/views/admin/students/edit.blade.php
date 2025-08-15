@extends('admin.admin_dashboard')
@section('admin_content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Update Student</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('student.update',$editStudent->id)}} enctype='multipart/form-data'>
              @csrf
              <input type="hidden" name="old_image" value={{$editStudent->profile_pic}}>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Student Name</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="name" value="{{$editStudent->name }}">
                  @error('name')
                  <div class="text-danger name-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="email" value="{{$editStudent->email }}">
                  @error('email')
                  <div class="text-danger email-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Password</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="password">
                  @error('password')
                  <div class="text-danger password-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Confirm Password</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="password_confirmation" value="">
                
                </div>
          
              </div>

            
                        
             
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">father Name</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="father_name" value="{{$editStudent->father_name }}">
                  @error('father_name')
                  <div class="text-danger father_name-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
             
              <div class="row mb-3">
                
                <label for="inputText" class="col-sm-2 col-form-label">Class</label>
                <div class="col-sm-10">
                  
                  <select class="form-select" aria-label="Default select example" name="class_id">
                    <option selected="" disabled>Select Class</option>
                    @foreach($classes as $class)
                    <option value="{{$class->id}}"{{$class->id==$editStudent->class_id?"selected":""}}>{{$class->class_name}}{{$class->section}}</option>
                    @endforeach
                  </select>
                  @error('class_id')
                  <div class="text-danger class_id-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div> 
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Phone</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="phone_number"  value="{{$editStudent->phone_number }}">
                  @error('phone_number')
                  <div class="text-danger phone_number-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div> 
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Student Image</label>
                <div class="col-sm-10">
                  <input type="file" class="form-control" name="profile_pic" accept="image/*">
                  @error('profile_pic')
                  <div class="text-danger profile_pic-error">{{ $message }}</div>
                  @enderror
                </div>
                <div class="row mb-3">
                
                  <div class="col-sm-10 mt-4" style="margin-left:200px">
                   <img src="{{$editStudent->url}}" alt="Admin"  width="150px" height="150px">
                  
                  </div>
                
              </div> <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Gender</label>
                <div class="col-sm-10">
                    <div class="row">
                        {{-- col-1 --}}
                        <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" 
                         value="male" {{$editStudent->gender=="male"?'checked':""}}>
                        <label class="form-check-label" for="gridRadios1">
                        Male
                        </label>
                        
                      </div>
                    </div>
                    {{-- endcol-1 --}}
                     {{-- col-2 --}}
                    <div class="col-md-3">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender"  value="female"
                        {{$editStudent->gender=="female"?'checked':""}}>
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
                  <input type="date" class="form-control" name="date_of_birth" value="{{$editStudent->date_of_birth}}">
                  @error('date_of_birth')
                  <div class="text-danger date_of_birth-error">{{ $message }}</div>
                  @enderror
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Address</label>
                  <div class="col-sm-10">
                    <textarea class="form-control" style="height: 100px" name="address"> {{$editStudent->address}}</textarea>
                    @error('address')
                    <div class="text-danger address-error">{{ $message }}</div>
                    @enderror
                  </div>
              </div>  
               
              </div> <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Religion</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="religion" value="{{$editStudent->religion}}">
                  @error('religion')
                  <div class="text-danger religion-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div> <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Admission Date</label>
                <div class="col-sm-10">
                  <input type="date" class="form-control" name="admissin_date" value="{{$editStudent->admissin_date}}">
                  @error('admissin_date')
                  <div class="text-danger admissin_date-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div> <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Admission Number</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="admission_number" value="{{$editStudent->admission_number}}">
                  @error('admission_number')
                  <div class="text-danger admission_number-error">{{ $message }}</div>
                  @enderror
                </div>
          
              </div> <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Blood Group</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="blood_group" value="{{$editStudent->blood_group}}">
                  @error('blood_group')
                  <div class="text-danger blood_group-error">{{ $message }}</div>
                  @enderror
                </div>
          
           


            
           

              <div class="row mb-3">
                
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-primary mt-5" value="Update Student">
                  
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
   $('input[name="father_name"]').on('input',function(){
   
   $('div.text-danger.father_name-error').hide();
   
   })
   $('select[name="class_id"]').on('input',function(){
   
   $('div.text-danger.class_id-error').hide();
   
   })
   $('input[name="phone_number"]').on('input',function(){
   
   $('div.text-danger.phone_number-error').hide();
   
   })
   $('input[name="profile_pic"]').on('input',function(){
   
   $('div.text-danger.profile_pic-error').hide();
   
   })
   $('input[name="gender"]').on('input',function(){
   
   $('div.text-danger.gender-error').hide();
   
   })
   $('input[name="date_of_birth"]').on('input',function(){
   
   $('div.text-danger.date_of_birth-error').hide();
   
   })
   $('textarea[name="address"]').on('input',function(){
   
   $('div.text-danger.address-error').hide();
   
   })
   $('input[name="religion"]').on('input',function(){
   
   $('div.text-danger.religion-error').hide();
   
   })
   $('input[name="admissin_date"]').on('input',function(){
   
   $('div.text-danger.admissin_date-error').hide();
   
   })
 
   $('input[name="admission_number"]').on('input',function(){
   
   $('div.text-danger.admission_number-error').hide();
   
   })
   $('input[name="blood_group"]').on('input',function(){
   
   $('div.text-danger.blood_group-error').hide();
   
   })
   
  
  

  }); 
   </script>
  @endsection