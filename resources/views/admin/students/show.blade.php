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
            <h2 class="mt-2">{{$details->name}}</h2>

            <h3 class="mt-2">{{$details->email}}</h3>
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
            
                <h5 class="card-title ms-5">Student Details</h5>
                
                <div class="row ms-5">
                  <div class="col-lg-3 col-md-4 label ">Full Name:</div>
                  <div class="col-lg-9 col-md-8">{{$details->name}}</div>
                </div>

                <div class="row  ms-5">
                  <div class="col-lg-3 col-md-4 label">email:</div>
                  <div class="col-lg-9 col-md-8">{{$details->email}}</div>
                </div>
                <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Class</div>
                    <div class="col-lg-9 col-md-8">{{$details['schoolclasses']['class_name']??'deleted'}}-{{$details['schoolclasses']['section']??'deleted'}}</div>
                  </div>
  
                <div class="row  ms-5">
                  <div class="col-lg-3 col-md-4 label">phone</div>
                  <div class="col-lg-9 col-md-8">{{$details->phone_number}}</div>
                </div>

                <div class="row  ms-5">
                  <div class="col-lg-3 col-md-4 label">Gender</div>
                  <div class="col-lg-9 col-md-8">{{$details->gender}}</div>
                </div>

                <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Date Of Joining</div>
                    <div class="col-lg-9 col-md-8">{{$details->date_of_birth}}</div>
                  </div>
                  
                <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Religion</div>
                    <div class="col-lg-9 col-md-8">{{$details->religion}}</div>
                  </div>
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Admission Date</div>
                    <div class="col-lg-9 col-md-8">{{$details->admissin_date}}</div>
                  </div>
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Admission Number</div>
                    <div class="col-lg-9 col-md-8">{{$details->admission_number}}</div>
                  </div>
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Blood Group</div>
                    <div class="col-lg-9 col-md-8">{{$details->blood_group}}</div>
                  </div>
                

               

                

              </div>

             


             
            </div><!-- End Bordered Tabs -->

          </div>
        </div>

      </div>
    </div>
  </section>
  
@endsection