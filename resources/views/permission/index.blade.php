@extends('admin.admin_dashboard')
@section('admin_content')

<div class="card">
    <div class="card-header">Manage Permissions</div>
    <div class="card-body">
       
        @can('create-permission')
        <a href="{{ route('permission.create') }}" class="btn btn-success btn-sm my-2 float-end "><i class="bi bi-plus-circle"></i> Add New Permission</a>
     @endcan
     <br><br><br>
        <table class="table datatable">
            <thead>
                <tr>
                <th scope="col">S#</th>
                <th scope="col">Name</th>
                <th scope="col">Action</th>

                
                </tr>
            </thead>
            <tbody>
                @forelse ($permissions as $permission)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $permission->name }}</td>
                    
                    <td>
                        <form action="{{ route('permission.destroy', $permission->id) }}">
                            @csrf
                            @if(auth()->user()->hasRole('Admin')||auth()->user()->hasAnyPermission(['show-permission','edit-permission','delete-permission']))
                            @can('show-permission')
                            <a href="{{ route('permission.show', $permission->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>
                            @endcan
                           
                                @can('edit-permission')
                                    <a href="{{ route('permission.edit', $permission->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>   
                                @endcan
    
                                @can('delete-permission')
                                    
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this permission?');"><i class="bi bi-trash"></i> Delete</button>
                                   
                                @endcan
                                @else
                                <h6>No Action Data</h6>
                                @endif
                            
    
                        </form>
                      </td>
                    
                </tr>
                @empty
                    <td colspan="5">
                        <span class="text-danger">
                            <strong>No User Found!</strong>
                        </span>
                    </td>
                @endforelse
            </tbody>
        </table>

      

    </div>
</div>




@endsection