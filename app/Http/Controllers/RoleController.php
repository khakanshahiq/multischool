<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

use DB;
use Auth;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:create-role|edit-role|show-role|delete-role', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-role', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-role', ['only' => ['edit', 'update']]);
        $this->middleware('permission:show-role', ['only' => ['show']]);
        $this->middleware('permission:delete-role', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resourcer.
     */
    public function index()
    {

        $user_id = auth()->user();
        if (auth()->user()->hasRole('Admin') || auth()->user()->hasAnyPermission(['create-role', 'edit-role','show-role', 'delete-role'])) {
            $roles = Role::where('user_id', $user_id->id)->orWhere('user_id', $user_id->admin_id)->orderBy('id', 'DESC')->paginate(3);
            return view('roles.index', ['roles' => $roles]);
        } else {
            return redirect()->back();
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->hasRole("Admin") || auth()->user()->hasPermissionTo('create-role')) {
            return view('roles.create', [
                'permissions' => Permission::get()
            ]);
        } else {
            return redirect()->back();
        }
    }

    /**
     * Store a newly created resource in storage.
     */




    public function store(StoreRoleRequest $request): RedirectResponse
    {

        $adminId = auth()->user()->hasRole('Admin') ? auth()->user()->id : auth()->user()->admin_id;


        $existingRole = Role::where('name', $request->name)->where('user_id', $adminId)->first();


        if ($existingRole) {
            return redirect()->back()->withErrors(['name' => 'Role already exists.']);
        }


        if ($request->name === "Super Admin" || $request->name === "Admin" || $request->name === "Teacher" || $request->name === "Student") {

            $role = Role::firstOrCreate([
                'user_id' => $adminId,
                'name' => $request->name
            ]);
            $permissions = Permission::whereIn('id', $request->permissions)->get(['name'])->toArray();
            $role->syncPermissions($permissions);
            return redirect()->route('roles.index')->withSuccess('New role is added successfully.');
        } else {

            return redirect()->back()->withError('Requested role is not allowed.');
        }
    }


    public function show(Role $role): View
    {

        if (Auth::user()->hasRole("Admin") || auth()->user()->hasAnyPermission(['create-role', 'edit-role', 'delete-role'])) {

            $user = Auth()->user();
            if ($role->user_id == $user->id || $role->user_id == $user->admin_id) {
                $rolePermissions = Permission::join("role_has_permissions", "permission_id", "=", "id")
                    ->where("role_id", $role->id)
                    ->select('name')
                    ->get();
                return view('roles.show', [
                    'role' => $role,
                    'rolePermissions' => $rolePermissions
                ]);
            } else {

                abort(403, 'You are not authorized to show roles.');
            }
        } else {

            abort(403, 'You are not authorized to show roles.');
        }

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role): View
    {
        $user = Auth::user();


        if ($user->hasRole("Admin") || $user->hasPermissionTo('edit-role')) {

            if ($role->name == 'Super Admin') {
                abort(403, 'SUPER ADMIN ROLE CANNOT BE EDITED');
            }
            if ($role->user_id == $user->id || $role->user_id == $user->admin_id || $user->hasRole('Super Admin')) {
                $rolePermissions = DB::table("role_has_permissions")
                    ->where("role_id", $role->id)
                    ->pluck('permission_id')
                    ->all();

                return view('roles.edit', [
                    'role' => $role,
                    'permissions' => Permission::get(),
                    'rolePermissions' => $rolePermissions
                ]);
            } else {
                abort(403, 'You are not authorized to edit this role.');
            }
        } else {
            abort(403, 'You are not authorized to edit roles.');
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $user_id = auth()->user()->hasRole("Admin") ? auth()->user()->id : auth()->user()->admin_id;
        $existingRole = Role::where('name', $request->name)
                            ->where('user_id', $user_id)
                            ->where('id', '!=', $role->id) 
                            ->first();
    
        if ($existingRole) {
            return redirect()->back()->withErrors(['name' => 'This role name is already taken'])->withInput();
        }

        $input = $request->only('name');
        $role->update($input);
        $permissions = Permission::whereIn('id', $request->permissions)->get(['name'])->toArray();
        $role->syncPermissions($permissions);

        return redirect()->route('roles.index')
            ->withSuccess('Role is updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role): RedirectResponse
    {
        // dd($role->name);
        if ($role->name == 'Super Admin') {
            abort(403, 'SUPER ADMIN ROLE CAN NOT BE DELETED');
        }
        if (auth()->user()->hasRole($role->name)) {
            abort(403, 'CAN NOT DELETE SELF ASSIGNED ROLE');
        }
        $role->delete();
        return redirect()->route('roles.index')
            ->withSuccess('Role is deleted successfully.');
    }
}