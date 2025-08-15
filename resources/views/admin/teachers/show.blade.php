@extends('admin.admin_dashboard')
@section('admin_content')
<div class="pagetitle">
  

  <section class="section profile">
    <div class="row">
      <div class="col-xl-4">

        <div class="card">
          <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
<h2 class="mb-4">Profile Image</h2>
            <img src="{{$details->url}}" alt="Profile" class="rounded-circle">
            <h2>{{$details->teacher_name}}</h2>
            <h3>{{$details->email}}</h3>
            <div class="social-links mt-2">
              <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
              <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
              <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
              <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
            </div>
          </div>
        </div>

      </div>

      <div class="col-xl-8">

        <div class="card">
          <div class="card-body pt-3">
            <!-- Bordered Tabs -->
           
            <div class="tab-content pt-2">

              <div class="tab-pane fade show active profile-overview" id="profile-overview">
            
                <h5 class="card-title ms-5">Teacher Details</h5>
                
                <div class="row ms-5">
                  <div class="col-lg-3 col-md-4 label ">Full Name:</div>
                  <div class="col-lg-9 col-md-8">{{$details->teacher_name}}</div>
                </div>

                <div class="row  ms-5">
                  <div class="col-lg-3 col-md-4 label">email:</div>
                  <div class="col-lg-9 col-md-8">{{$details->email}}</div>
                </div>

                <div class="row  ms-5">
                  <div class="col-lg-3 col-md-4 label">gender</div>
                  <div class="col-lg-9 col-md-8">{{$details->gender}}</div>
                </div>

                <div class="row  ms-5">
                  <div class="col-lg-3 col-md-4 label">Date Of Birth</div>
                  <div class="col-lg-9 col-md-8">{{$details->date_of_birth}}</div>
                </div>

                <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Date Of Joining</div>
                    <div class="col-lg-9 col-md-8">{{$details->date_of_joining}}</div>
                  </div>
                  
                <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Phone Number</div>
                    <div class="col-lg-9 col-md-8">{{$details->phone_number}}</div>
                  </div>
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Martial Status</div>
                    <div class="col-lg-9 col-md-8">{{$details->martial_status}}</div>
                  </div>
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Address</div>
                    <div class="col-lg-9 col-md-8">{{$details->address}}</div>
                  </div>
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Qualification</div>
                    <div class="col-lg-9 col-md-8">{{$details->qualification}}</div>
                  </div>
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Work Experience</div>
                    <div class="col-lg-9 col-md-8">{{$details->work_experience}}</div>
                  </div>
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Status</div>
                    <div class="col-lg-9 col-md-8">{{$details->status}}</div>
                  </div>
                

               

                

              </div>

             


              <div class="tab-pane fade pt-3" id="profile-change-password">
                <!-- Change Password Form -->
                <form>

                  <div class="row mb-3">
                    <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                    <div class="col-md-8 col-lg-9">
                      <input name="password" type="password" class="form-control" id="currentPassword">
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                    <div class="col-md-8 col-lg-9">
                      <input name="newpassword" type="password" class="form-control" id="newPassword">
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                    <div class="col-md-8 col-lg-9">
                      <input name="renewpassword" type="password" class="form-control" id="renewPassword">
                    </div>
                  </div>

                  <div class="text-center">
                    <button type="submit" class="btn btn-primary">Change Password</button>
                  </div>
                </form><!-- End Change Password Form -->

              </div>

            </div><!-- End Bordered Tabs -->

          </div>
        </div>

      </div>
    </div>
  </section>
  
@endsection