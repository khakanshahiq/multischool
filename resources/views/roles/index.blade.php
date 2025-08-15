@extends('admin.admin_dashboard')
@section('admin_content')

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            @if(session('success'))
            <div class="alert alert-success" id="success-message">
                {{session('success')}}
            </div>

            @endif
            <div class="card">
                <div class="card-body">
                    
                    @can('create-role')
                    <a href="{{ route('roles.create') }}" class="btn btn-success btn-sm my-2 float-end "><i class="bi bi-plus-circle"></i> Add New Role</a>
                    @endcan
                    <br><br><br>
                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>name</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $key => $role)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $role->name }}</td>
                                <td>
                                    <form action="{{ route('roles.destroy', $role->id) }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        @if(auth()->user()->hasRole('Admin') ||auth()->user()->hasAnyPermission(['edit-class','show-class','delete-class']))
                                        @can('show-role')
                                        <a href="{{ route('roles.show', $role->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>
                                        @endcan
                                        @if ($role->name != 'Super Admin')
                                        @can('edit-role')
                                        <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                                        @endcan

                                        @can('delete-role')
                                        @if ($role->name != Auth::user()->hasRole($role->name))
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this role?');"><i class="bi bi-trash"></i> Delete</button>
                                        @endif
                                        @endcan
                                        @endif
                                        @else
                                        <h6>No Action Data</h6>
                                        @endif

                                    </form>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="3">
                                    <span class="text-danger">
                                        <strong>No Role Found!</strong>
                                    </span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <!-- End Table with stripped rows -->
                    {{ $roles->links() }} <!-- Pagination links -->

                </div>
            </div>

        </div>
    </div>

    <script>
function hideMessage(message,delay){
setTimeout(function(){

message.style.display="none";

},delay)

}
const success_message=document.getElementById('success-message');

hideMessage(success_message,2000)

    </script>
</section>

@endsection
