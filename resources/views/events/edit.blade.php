@extends('admin.admin_dashboard')
@section('admin_content')
<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
         
          <div class="card-body">
            <h5 class="card-title">Add Event</h5>

            <!-- General Form Elements -->
            <form method="post" action={{route('event.update',$editEvent->id)}} enctype="multipart/form-data">
              @csrf
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Event Name</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" name="event_name" value="{{ $editEvent->event_name }}">
                  @error('event_name')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
          
              </div>
             
            

            <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Description</label>
                <div class="col-sm-10">
                  <textarea class="form-control" style="height: 100px" name="description">{{ $editEvent->description }}</textarea>
                  @error('description')
                  <div class="text-danger">{{ $message }}</div>
                  @enderror
                </div>
            </div>  
            <div class="row mb-3">
              <label for="inputText" class="col-sm-2 col-form-label">Image</label>
              <div class="col-sm-10">
                <input type="file" class="form-control" name="image">
                @error('image')
                <div class="text-danger image-error">{{ $message }}</div>
                @enderror
              </div>
        
            </div>

            <div class="row mb-3">
             
              <div  class="col-sm-10 mt-4" style="margin-left:200px">
               <img src="{{$editEvent->url}}" alt="" width="200" height="200">
              </div>
        
            </div>
            <div class="row mb-3">
              <label for="inputText" class="col-sm-2 col-form-label">Start Date</label>
              <div class="col-sm-10">
                <input type="date" class="form-control" name="start_date" value="{{ $editEvent->start_date }}">
                @error('start_date')
                <div class="text-danger start_date-error">{{ $message }}</div>
                @enderror
              </div>
        
            </div>
            <div class="row mb-3">
              <label for="inputText" class="col-sm-2 col-form-label">End Date</label>
              <div class="col-sm-10">
                <input type="date" class="form-control" name="end_date" value="{{$editEvent->end_date  }}">
                @error('end_date')
                <div class="text-danger end_date-error">{{ $message }}</div>
                @enderror
              </div>
        
            </div>
           
            
                <div class="row mb-3">
                
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-primary mt-5" value="Update Event">
                  
                </div>
              </div>

            </form><!-- End General Form Elements -->

          </div>
        </div>

      </div>

     
    </div>
  </section>
  @endsection