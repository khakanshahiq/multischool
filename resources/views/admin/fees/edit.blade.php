@extends('admin.admin_dashboard')
@section('admin_content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Edit Fees</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('schoolfee.update',$editFees->id)}}>
              @csrf
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Classes</label>
                <div class="col-sm-10">
                    <select class="form-select" aria-label="Default select example" name="class_id">
                        <option selected="" disabled>Select Class</option>
                        @foreach($schoolClasses as $class)
                        <option value="{{$class->id}}"{{$class->id==$editFees->class_id? 'selected':''}}>{{$class->class_name}}</option>
                        @endforeach
                      </select>
                  @error('class_id')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Admission Fee</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="admission_fee" value="{{$editFees->admission_fee }}">
                  @error('admission_fee')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Class Fee</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="class_fee" value="{{$editFees->class_fee}}">
                  @error('class_fee')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                </div>
                
              </div>
           


            
           

              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Submit Button</label>
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-primary" value="Update Class">
                  
                </div>
              </div>

            </form><!-- End General Form Elements -->

          </div>
        </div>

      </div>

     
    </div>
  </section>
  @endsection