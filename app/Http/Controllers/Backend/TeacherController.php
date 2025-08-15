<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

use Carbon\Carbon;


use App\Models\User;
use App\Models\Schoolclass;
use Auth;
use Hash;
use DB;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:create-teacher|show-teacher|edit-teacher|delete-teacher', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-teacher', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-teacher', ['only' => ['edit', 'update']]);
        $this->middleware('permission:show-teacher', ['only' => ['show']]);

        $this->middleware('permission:delete-teacher', ['only' => ['destroy']]);
    }

    public function index(Role $role)
    {
        $user = Auth::user();


        if ($user->hasRole('Admin') || $user->hasAnyPermission(['create-teacher', 'edit-teacher', 'show-teacher', 'delete-teacher'])) {

            $teachers = User::where(function ($query) use ($user) {
                $query->where('admin_id', $user->id)
                    ->orWhere('admin_id', auth()->user()->admin_id);
            })->whereHas('roles', function ($query) {
                $query->where('name', 'Teacher');
            })->where('id', '!=', $user->id)
                ->get();

            return view('admin.teachers.index', compact('teachers'));
        } else {

            abort(403, 'Unauthorized action.');
        }
    }


    public function create()
    {

        if (auth()->user()->hasRole('Admin') || auth()->user()->hasPermissionTo('create-teacher')) {

            $permissions = Permission::pluck('name')->all();

            // dd($permissions);
            return view('admin.teachers.create', compact('permissions'));
        } else {
            abort(403, 'Unauthorized action.');


        }


    }
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'name' => 'required|min:4|max:20',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->where(function ($query) use ($request) {
                    return $query->where('admin_id', Auth::user()->admin_id);
                }),
            ],
            // 'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'martial_status' => 'required',
            'phone_number' => 'required|integer',
            'date_of_joining' => 'required|date|after:yesterday|max:12',
            // 'date_of_birth' => 'required|date|before:2004-04-15',
            'date_of_birth' => [
                'required',

                'before:' . Carbon::now()->subYears(20)->format('Y-m-d')
            ],
            'gender' => 'required',
            'address' => 'required',
            'profile_pic' => 'required',
            'qualification' => 'required',
            'work_experience' => 'required',


        ]);
        $image = request()->file('profile_pic');
        $upload = cloudinary()->upload($image->getRealPath(), ['folder' => 'teacher']);
        $Public_id = $upload->getPublicId();
        $url = $upload->getSecurePath();


        $user_id = auth()->user()->hasRole('Admin') ? auth()->user()->id : auth()->user()->admin_id;

        $existingUser = User::where('name', $request->name)
            ->where('email', $request->email)
            ->where('admin_id', $user_id)
            ->first();
        if ($existingUser) {
            return redirect()->back()->withErrors(['email' => 'This name and email already taken']);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'admin_id' => $user_id,
            'password' => Hash::make($request->password),
            'martial_status' => $request->martial_status,
            'phone_number' => $request->phone_number,
            'date_of_joining' => $request->date_of_joining,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'address' => $request->address,
            'public_id' => $Public_id,
            'url' => $url,
            'qualification' => $request->qualification,
            'work_experience' => $request->work_experience,
            'status' => 'active',
        ]);
        // $user->assignRole($request->roles);
        $user->assignRole('Teacher');
        if ($request->has('permissions')) {
            $permissions = Permission::whereIn('id', $request->permissions)->get(['name'])->toArray();
            if ($permissions) {
                $user->syncPermissions($permissions);
            }
        }


        return redirect()->route('teacher.index')->withSuccess('teacher added successfull');
    }
    public function edit($id)
    {

        if (auth()->user()->hasRole('Admin') || auth()->user()->hasPermissionTo('edit-teacher')) {

            $adminId = auth()->id();
            $editTeacher = User::where(function ($query) use ($adminId) {
                $query->where('admin_id', $adminId)->orWhere('admin_id', auth()->user()->admin_id);
            })->whereHas('roles', function ($query) {
                $query->where('name', 'Teacher');
            })->where('id', $id)->first();


            if (!$editTeacher) {
                return redirect()->back();
            }
            $permissions = Permission::all();



            $rolePermissions = $editTeacher->permissions->pluck('id')->toArray();

            return view('admin.teachers.edit', compact('editTeacher', 'permissions', 'rolePermissions'));
        } else {
            abort(403, 'Unauthorized action.');

        }


    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|min:4|max:20',
            // 'email' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'gender' => 'required',
            // 'date_of_birth' => 'required',
            'date_of_birth' => [
                'required',

                'before:' . Carbon::now()->subYears(20)->format('Y-m-d')
            ],
            'date_of_joining' => 'required|date|max:12',
            'phone_number' => 'required|integer',
            'martial_status' => 'required',
            'address' => 'required',
            'qualification' => 'required',
            'work_experience' => 'required',
        ]);
        $user_id=auth()->user()->hasRole("Admin")?auth()->user()->id:auth()->user()->admin_id;

        $existingUser = User::where('email', $request->email)
        ->where('admin_id', $user_id)
        ->where('id', '!=', $request->id) 
        ->first();


if ($existingUser) {
return redirect()->back()->withErrors(['email' => 'This email is already taken']);
}
    $teacher = User::find($id);
        $public_id = $teacher->public_id;
        $url = $teacher->url;

        if (!$teacher) {
            return redirect()->back()->withErrors(['Teacher not found']);
        }

        if ($request->hasFile('profile_pic')) {

            if ($public_id) {
                Cloudinary::destroy($public_id);
            }
            $file = $request->file('profile_pic');
            $upload = cloudinary()->upload($file->getRealPath(), ['folder' => 'teacher']);
            $public_id = $upload->getPublicId();
            $url = $upload->getSecurePath();
            $teacher->public_id = $public_id;
            $teacher->url = $url;
        }


        $teacher->name = $request->name;
        $teacher->email = $request->email;
        if ($request->filled('password')) {
            $teacher->password = Hash::make($request->password);
        }
        $teacher->gender = $request->gender;
        $teacher->date_of_birth = $request->date_of_birth;
        $teacher->date_of_joining = $request->date_of_joining;
        $teacher->phone_number = $request->phone_number;
        $teacher->martial_status = $request->martial_status;
        $teacher->address = $request->address;
        $teacher->qualification = $request->qualification;
        $teacher->work_experience = $request->work_experience;
        $teacher->save();
        $teacher->syncRoles("Teacher");
        if ($request->has('permissions')) {
            $selectedPermissions = $request->permissions;
            $permissions = Permission::whereIn('id', $selectedPermissions)->get();
            $teacher->syncPermissions($permissions);
        } else {

            $teacher->permissions()->detach();
        }
        return redirect()->route('teacher.index')->withSuccess('Teacher updated successfully');
    }


    public function show($id)
    {
        if (auth()->user()->hasRole('Admin') || auth()->user()->hasPermissionTo('show-teacher')) {

            $admin_id = auth()->id();
            $details = User::where(function ($query) use ($admin_id) {

                $query->where('admin_id', $admin_id)->orWhere('admin_id', auth()->user()->admin_id);

            })->whereHas('roles', function ($query) {
                $query->where('name', 'Teacher');

            })->where('id', $id)->first();
            if (!$details) {
                return redirect()->back();
            }



            return view('admin.teachers.show', compact('details'));
        } else {
            abort(403, 'Unauthorized action.');
        }



    }

    public function destroy($id)
    {
        if (auth()->user()->hasRole('Admin') || auth()->user()->hasPermissionTo('delete-teacher')) {
        
        $admin_id = auth()->id();

        $teacher = User::where(function ($query) use ($admin_id) {
            $query->where('admin_id', $admin_id)->orWhere('admin_id', auth()->user()->admin_id);
        })->where('id', $id)->first();
        $public_id = $teacher->public_id;
        Cloudinary::destroy($public_id);
        $teacher->delete();

        return redirect()->route('teacher.index')->withSuccess('teacher deleted successfull');
    }
    else{
        abort(403, 'Unauthorized action.');
    }


    }



}
