@extends('admin.admin_dashboard')
@section('admin_content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Edit Role</h5>

            <!-- General Form Elements -->
            <form action="{{ route('roles.update', $role->id) }}" method="post">
                @csrf
                @method("PUT")
              <div class="row mb-3">
                <label for="inputText" class="col-sm-2 col-form-label">Name</label>
                <div class="col-sm-10">
                  <input type="text"  class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ $role->name }}">
                  
                  @if ($errors->has('name'))
                <span class="text-danger">{{ $errors->first('name') }}</span>
                @endif
                </div>
              </div>
            
             


              <div class="row mb-3">
                <div>
                Permission All:<input class="form-check-input" type="checkbox" id="selectAllCheckbox">
              </div>
                <label class="col-sm-2 col-form-label">Permissions</label>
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
                
              
                  @if ($errors->has('permissions'))
                 <span class="text-danger">{{ $errors->first('permissions') }}</span>
                    @endif
                </div>
              </div>

              <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Submit Button</label>
                <div class="col-sm-10">
                    <input type="submit" class=" btn btn-primary" value="Update Role">
              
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
$('#selectAllCheckbox').click(function(){
 
if($(this).is(':checked')){

$('input[type=checkbox]').prop('checked',true);


}
else{
$('input[type=checkbox]').prop('checked',false);


}


})

  
})



</script>


@endsection