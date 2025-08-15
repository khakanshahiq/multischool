@extends('admin.admin_dashboard')
@section('admin_content')
<div class="pagetitle">
  

  <section class="section profile">
    <div class="row">
      

      <div class="col-xl-12">

        <div class="card">
          <div class="card-body pt-3">
            <!-- Bordered Tabs -->
           
            <div class="tab-content pt-2">

              <div class="tab-pane fade show active profile-overview" id="profile-overview">
            
                <h5 class="card-title ms-5">Assing Subject Details</h5>
                <div class="row ms-5">
                  <div class="col-lg-3 col-md-4 label ">Teacher</div>
                  <div class="col-lg-9 col-md-8">{{$details['teachers']['name']}}</div>
                </div>
                
                <div class="row ms-5">
                  <div class="col-lg-3 col-md-4 label ">Class</div>
                  <div class="col-lg-9 col-md-8">{{$details['schoolclasses']['class_name']}}</div>
                </div>

                <div class="row  ms-5">
                  <div class="col-lg-3 col-md-4 label">Subjects</div>
                  <div class="col-lg-9 col-md-8">{{$details['subjects']['subject_name']}}</div>
                </div>

               
                  
                
                  <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Status</div>
                    <div class="col-lg-9 col-md-8">{{$details->status}}</div>
                  </div>
                

               

                

              </div>

             


              

            </div><!-- End Bordered Tabs -->

          </div>
        </div>

      </div>
    </div>
  </section>
  
@endsection