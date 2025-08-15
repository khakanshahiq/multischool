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
            
                <h5 class="card-title ms-5">fees Details</h5>
                
                <div class="row ms-5">
                  <div class="col-lg-3 col-md-4 label ">Admission Fee:</div>
                  <div class="col-lg-9 col-md-8">{{$details->admission_fee}}</div>
                </div>

                <div class="row  ms-5">
                  <div class="col-lg-3 col-md-4 label">Class Fee:</div>
                  <div class="col-lg-9 col-md-8">{{$details->class_fee}}</div>
                </div>
                <div class="row  ms-5">
                    <div class="col-lg-3 col-md-4 label">Class Name:</div>
                    <div class="col-lg-9 col-md-8">{{$details->class_id}}</div>
                  </div>
  
                
                
                  
              
                

               

                

              </div>

             


             
            </div><!-- End Bordered Tabs -->

          </div>
        </div>

      </div>
    </div>
  </section>
  
@endsection