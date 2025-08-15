<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Schoolclass;
use Spatie\Permission\Models\Role;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use App\Models\User;
use Auth;
use Hash;
use Carbon\Carbon;



class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:create-student|edit-student|show-student|delete-student', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-student', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-student', ['only' => ['edit', 'update']]);
        $this->middleware('permission:show-student', ['only' => ['show']]);
        $this->middleware('permission:delete-student', ['only' => ['destroy']]);
    }
    public function index()
{
    if (auth()->user()->hasRole('Admin') || 
        auth()->user()->hasAnyPermission(['create-student','edit-student','show-student','delete-student'])) {
       
        $user = auth()->user();
        $students = User::where(function ($query) use ($user) {
            $query->where('admin_id', $user->id)
                  ->orWhere('admin_id', auth()->user()->admin_id);
        })
        ->whereHas('roles', function ($query) {
            $query->where('name', 'Student');
        })
        ->get();
        
        return view('admin.students.index', compact('students'));
    } else {
        abort(403, 'Unauthorized action.');
    }
}




    public function create()
    {
        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasPermissionTo('create-student')) {
            abort(403, 'Unauthorized action.');
        }
        $user_id = Auth::user()->id;

        $adminId = Auth::user()->admin_id;
        // dd($adminId);
        $classes = Schoolclass::where('user_id', $adminId)->orWhere('user_id', $user_id)->get();

        return view('admin.students.create', compact('classes'));


    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:users|min:4|max:20',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'blood_group' => 'required',
            'admission_number' => 'required|max:12',
            'admissin_date' => 'required',
            'religion' => 'required',
            'class_id' => 'required',
            'father_name' => 'required',
            'phone_number' => 'required|integer',
            // 'date_of_birth' => 'required',
            'date_of_birth' => [
                'required',

                'before:' . Carbon::now()->subYears(5)->format('Y-m-d')
            ],
            'gender' => 'required',
            'address' => 'required',
            'profile_pic' => 'required',


        ]);

        $file = request()->file('profile_pic');
        $upload = cloudinary()->upload($file->getRealPath(), ['folder' => 'student']);
        $public_id = $upload->getPublicId();
        $url = $upload->getSecurePath();

        //  $adminId = auth()->user()->admin_id;
        $adminId = auth()->user()->hasRole('Admin') ? auth()->user()->id : auth()->user()->admin_id;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'admin_id' => $adminId,
            'password' => $request->password,
            'blood_group' => $request->blood_group,
            'admission_number' => $request->admission_number,
            'admissin_date' => $request->admissin_date,
            'religion' => $request->religion,
            'class_id' => $request->class_id,
            'father_name' => $request->father_name,
            'phone_number' => $request->phone_number,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'address' => $request->address,
            'public_id' => $public_id,
            'url' => $url,
            'status' => 'active',

        ]);
        $user->assignRole("Student");

        return redirect()->route('student.index')->withSuccess('student created successfull');

    }

    public function edit($id)
    {

        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasPermissionTo('edit-student')) {
            abort(403, 'Unauthorized action.');
        }

        $adminId = auth()->user()->admin_id;
        $userId = auth()->id();
        $editStudent = User::where(function ($query) use ($adminId, $userId, $id) {
            $query->where('admin_id', $adminId)
                ->where('id', $id);
            $query->orWhere(function ($query) use ($userId, $id) {
                $query->where('id', $id)
                    ->where('admin_id', $userId);
            });
        })
            ->whereHas('roles', function ($query) {
                $query->where('name', 'Student');
            })
            ->first();
        if (!$editStudent) {
            return redirect()->back();
        }
        $classes = Schoolclass::where('user_id', $adminId)->orWhere('user_id', $userId)->get();
        return view('admin.students.edit', compact('editStudent', 'classes'));
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $validated = $request->validate([

            'name' => 'required|min:4|max:20',
            'email' => 'required|email',
            'password' => 'nullable|string|min:8|confirmed',

            'blood_group' => 'required',
            'admission_number' => 'required|max:12',
            'admissin_date' => 'required',
            'religion' => 'required',
            'class_id' => 'required',
            'father_name' => 'required',
            'phone_number' => 'required',
            // 'date_of_birth' => 'required',
            'date_of_birth' => [
                'required',
                'before:'.Carbon::now()->subYears(5)->format('Y-m-d')
            ],
            'gender' => 'required',
            'address' => 'required',


        ]);
        $user_id=auth()->user()->hasRole("Admin")?auth()->user()->id:auth()->user()->admin_id;

        $existingUser = User::where('email', $request->email)
        ->where('admin_id', $user_id)
        ->where('id', '!=', $request->id) 
        ->first();


if ($existingUser) {
return redirect()->back()->withErrors(['email' => 'This email is already taken']);
}
        if ($request->file('profile_pic')) {

            $student = User::find($id);
            $public_id = $student->public_id;
            if ($request->hasFile('profile_pic')) {
               cloudinary()->destroy($public_id);
                $file = request()->file('profile_pic');
                $upload = cloudinary()->upload($file->getRealPath(), ['folder' => 'student']);
                $public_id = $upload->getPublicId();
                $url = $upload->getSecurePath();
                $student->public_id = $public_id;
                $student->url = $url;

            }
            
            $adminId = auth()->user()->hasRole('Admin') ? auth()->user()->id : auth()->user()->admin_id;

            $student->name = $request->name;
            $student->email = $request->email;
            $student->admin_id = $adminId;
            if ($request->filled('password')) {
                $student->password = Hash::make($request->password);
            }
            $student->blood_group = $request->blood_group;
            $student->admission_number = $request->admission_number;
            $student->admissin_date = $request->admissin_date;
            $student->religion = $request->religion;
            $student->class_id = $request->class_id;
            $student->father_name = $request->father_name;
            $student->phone_number = $request->phone_number;
            $student->date_of_birth = $request->date_of_birth;
            $student->gender = $request->gender;
            $student->address = $request->address;
            $student->status = "active";

            $student->save();
            return redirect()->route('student.index')->withSuccess('student updated with image successfull');

        } else {
            user::findOrFail($id)->update([

                'name' => $request->name,
                'email' => $request->email,
                'blood_group' => $request->blood_group,
                'admission_number' => $request->admission_number,
                'admissin_date' => $request->admissin_date,
                'religion' => $request->religion,
                'class_id' => $request->class_id,
                'father_name' => $request->father_name,
                'phone_number' => $request->phone_number,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'address' => $request->address,
                'status' => "active",



            ]);

            return redirect()->route('student.index')->withSuccess('student updated without image successfull');
        }
    }
    public function show($id)
    {
        if (auth()->user()->hasRole('Admin') || auth()->user()->hasPermissionTo('show-student')) {
       
        $admin_id = Auth::user()->id;
        // $adminId = Auth::user()->admin_id;

        // dd($admin_id);
        $details = User::Where(function($query) use($admin_id ){

            $query->where('admin_id',$admin_id)->orWhere('admin_id',auth()->user()->admin_id);
        })->where('id', $id)
            ->whereHas('roles', function ($query) {
                $query->where("name", "Student");

            })->first();
        if (!$details) {

            return redirect()->back();
        }


        return view('admin.students.show', compact('details'));

    }
    else{
        abort(403, 'Unauthorized action.');
    }

    }

    public function destroy($id)
    {
        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasPermissionTo('delete-student')) {
            abort(403, 'Unauthorized action.');
        }
        $admin_id = auth()->id();
       $student = User::where( function($query) use($admin_id){
            $query->where('admin_id',$admin_id)->orWhere('admin_id',auth()->user()->admin_id);
        })->where('id', $id)->first();
       
        $public_id = $student->public_id;
        cloudinary()->destroy($public_id);
        $student->delete();

        return redirect()->route('student.index')->withSuccess('student deleted successfull');



    }


}
