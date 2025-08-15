@extends('admin.admin_dashboard')
@section('admin_content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Event Information
                </div>
                <div class="float-end">
                    <a href="{{ route('roles.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                @foreach($permissions as $permission)

                <div class="mb-3 row">
                    <label for="name" class="col-md-2 col-form-label text-start"><strong>Name:</strong></label>
                    <div class="col-md-3" style="line-height: 35px;">
                        {{$permission->event_name}}
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="name" class="col-md-3 col-form-label text-start"><strong>Description:</strong></label>
                    <div class="col-md-6" style="line-height: 35px; ">
                        {{$permission->description}}
                    </div>
                </div>
                
                @endforeach
            </div>
        </div>
    </div>
</div>    

@endsection
