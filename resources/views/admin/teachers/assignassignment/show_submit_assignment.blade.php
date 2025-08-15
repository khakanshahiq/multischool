@extends('admin.admin_dashboard')
@section('admin_content')
<div class="pagetitle">
  

  <section class="section profile">
    <div class="row">
     

      

      <div class="col-xl-8">

        <div class="card">
          <div class="card-body pt-3">
            <!-- Bordered Tabs -->
           
            <div class="tab-content pt-2">

              <div class="tab-pane fade show active profile-overview" id="profile-overview">
            
                <h5 class="card-title ms-5">Assignment Details</h5>
                <div class="row  ms-5">
                  <div class="col-lg-3 col-md-4 label">Student Name:</div>
                  <div class="col-lg-9 col-md-8">{{ $details['students']['name'] ?? ' deleted' }} </div>
                </div>
                
              <div class="row  ms-5">
                  <div class="col-lg-3 col-md-4 label">Class:</div>
                  <div class="col-lg-9 col-md-8">{{ $details['schoolclasses']['class_name'] ?? 'class deleted' }} - {{ $details['schoolclasses']['section'] ?? 'section deleted' }}</div>
                </div>
                
                <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Subject:</div>
                    <div class="col-lg-9 col-md-8">{{$details['subjects']['subject_name']??'subject deleted'}}</div>
                  </div>
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Assign Date:</div>
                    <div class="col-lg-9 col-md-8">{{$details->assign_date}}</div>
                  </div>
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Submit Date:</div>
                    <div class="col-lg-9 col-md-8">{{$details->submit_date}}</div>
                  </div>
                
                 
                  
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Status</div>
                    <div class="col-lg-9 col-md-8">{{$details->status}}</div>
                  </div>
                  <div class="row ms-5">
                    <div class="col-lg-3 col-md-4 label ">Document:</div>
                    <div class="col-lg-9 col-md-8">
                        <img src="{{!empty($details->document)? url("upload/assignment_image/". $details->document):'no image'}}" width="300" height="300" alt="">
                    </div>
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