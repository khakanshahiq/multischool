@extends('admin.admin_dashboard')
@section('admin_content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Add Role</h5>
            @if(session('error'))
            <div id="error-message" class="alert alert-danger">
                {{ session('error') }}
            </div>
            
        @endif
        
            <!-- General Form Elements -->
            <form action="{{ route('roles.store') }}" method="post">
                @csrf
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Name</label>
                <div class="col-sm-10">
                  <input type="text"  class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}">
                  
                  @if ($errors->has('name'))
                <span class="text-danger name-error">{{ $errors->first('name') }}</span>
                @endif
                </div>
              </div>
            
             
            <div class="row mb-3">
              <div>
                Permission All:<input class="form-check-input" type="checkbox" id="permissionAllSelect">
              </div>
                <label class="col-sm-2 col-form-label">Permissions</label>
               
                <div class="col-sm-10">
                    <div class="checkbox-container">

                        @foreach ($permissions as $permission)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="permission_{{ $permission->id }}" {{ in_array($permission->id, old('permissions') ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="permission_{{ $permission->id }}">
                                    {{ $permission->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @if ($errors->has('permissions'))
                        <span class="text-danger  permissions-error">{{ $errors->first('permissions') }}</span>
                    @endif
                </div>
            </div>
            

              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Submit Button</label>
                <div class="col-sm-10">
                    <input type="submit" class=" btn btn-primary" value="Add Role">
              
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
   
   $('span.text-danger.name-error').hide();
   
   })
 
   $('input[name="permissions"]').on('input',function(){
   
   $('span.text-danger.permissions-error').hide();
   
   })
 
  
 

  }); 
   </script>
<script>

  // Function to hide a message element after a specified time
function hideMessage(messageElement, delay) {
    setTimeout(function() {
        messageElement.style.display = 'none';
    }, delay);
}

// Example usage
var errorMessage = document.getElementById('error-message');
hideMessage(errorMessage, 2000); 

</script>
<script>
$(document).ready(function(){
$('#permissionAllSelect').click(function(){

if($(this).is(':checked')){
$('input[type=checkbox]').prop('checked',true)


}
else{

  $('input[type=checkbox]').prop('checked',false)

}


})



})


</script>


@endsection