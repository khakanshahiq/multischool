<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Auth;
use Hash;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('admin.index');
    }
    // public function login(Request $request)
    // {
    //     $credentials = $request->only('email', 'password');

    //     if (Auth::attempt($credentials)) {
    //         // Authentication passed
    //         return redirect()->intended('/home');
    //     }

    //     // Authentication failed
    //     return redirect()->route('login')->withErrors(['email' => 'Invalid credentials']);
    // }
    

public function logout(){
    Session::flush();

    Auth::logout();

    return redirect('/login');



}

public function adminProfile(){
$users=Auth::user();

return view('admin.admin_profile',compact('users'));

}
public function updateAdminProfile(Request $request,$id){
    // dd($request->all());
    $filename="";
    $profile_update=User::find($id);
    $profile_update->email=$request->email;
    $profile_update->phone_number=$request->phone_number;
    $profile_update->address=$request->address;
    
    $public_id=$profile_update->public_id;
    if($request->file('profile_pic')){
        // $file=$request->file('profile_pic'); 
        // $filename=date('ymdHi').$file->getClientOriginalName();
        // $file->move(public_path('upload/admin_image'),$filename);
        // $profile_update['profile_pic']=$filename;
        if( $public_id){

            cloudinary()->destroy($public_id);
        }
        
        $file=request()->file('profile_pic');
        $upload = cloudinary()->upload($file->getRealPath(),['folder'=>'admin']);
        $public_id=$upload->getPublicId();
        $url=$upload->getSecurePath();
        $profile_update->public_id= $public_id;
        $profile_update->url=$url;
 
     }
     


$profile_update->save();

return redirect()->back()->with('success','admin profile updated successfull');

}
public function updatePassword(Request $request){

$request->validate([
'old_password'=>'required',
'new_password'=>'required|confirmed'

]);
if(!Hash::check($request->old_password,auth::user()->password)){
return redirect()->back()->with('error','old password does not match');

}
User::whereId(Auth::user()->id)->update([

'password'=>Hash::Make($request->new_password),

]);
return redirect()->back()->with('success','password updated successfull');


}

}
