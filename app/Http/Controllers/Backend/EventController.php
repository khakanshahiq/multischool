<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Auth;

class EventController extends Controller
{
    
public function index(){
    $user = auth()->user();
    
    if (!$user->hasRole('Super Admin')) {
        abort(403, 'Unauthorized.');
       
    }
$events=Event::all();
return view ('events.index',compact('events'));

}
public function create(){
    $user = auth()->user();
    
    if (!$user->hasRole('Super Admin')) {
        abort(403, 'Unauthorized.');
       
    }
    return view ('events.create');


}

public function store(Request $request){

    $validated = $request->validate([
        'event_name' => 'required',
        'description' => 'required',
        'image'=>'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        'start_date'=>'required|date|after:yesterday',
        'end_date'=>'required|date|after:yesterday',
        
        ]);
        $file=request()->file('image');
        $upload = cloudinary()->upload($file->getRealPath(),['folder'=>'events']);
        $public_id= $upload->getPublicId();
       $url=$upload->getSecurePath();

        Event::create([

            'event_name'=>$request->event_name,
            'description'=>$request->description,
            'public_id'=>$public_id,
            'url'=>$url,
            'start_date'=>$request->start_date,
            'end_date'=>$request->end_date,
            'user_id'=>Auth::user()->id,
                ]);
                
   return redirect()->route('event.index')->withSuccess('event added successfull');


}
public function edit($id){
    $user = auth()->user();
    
    if (!$user->hasRole('Super Admin')) {
        abort(403, 'Unauthorized.');
       
    }

$user_id=auth()->id();
$editEvent=Event::where('user_id',$user_id)->where('id',$id)->first();

return view ('events.edit',compact('editEvent'));
}

public function update(Request $request,$id){

    $validated = $request->validate([
        'event_name' => 'required',
        'description' => 'required',
        'image'=>'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'start_date'=>'required|date|after:yesterday',
        'end_date'=>'required|date|after:yesterday'
        
        ]);

        $updateEvent=Event::find($id);
        $public_id=$updateEvent->public_id;
        if(request()->hasFile('image')){
            $file=request()->file('image');
            cloudinary()->destroy($public_id);
            $upload = cloudinary()->upload($file->getRealPath(),['folder'=>'events']);
        $public_id= $upload->getPublicId();
       $url=$upload->getSecurePath();
       $updateEvent->public_id=$public_id;
       $updateEvent->url=$url;

        }

        $updateEvent->update([

            'event_name'=>$request->event_name,
            'description'=>$request->description,
            'start_date'=>$request->start_date,
            'end_date'=>$request->end_date,
            
                ]);
   return redirect()->route('event.index')->withSuccess('event updated successfull');


}

public function show($id){
    if(auth::user()->hasRole("Super Admin")){
    $permissions=Event::where('id',$id)->get();
    return view('events.show',compact('permissions'));

}
    
else{
    return redirect()->back();
    
    } 
    
    }
public function destroy($id){
    $user = auth()->user();
    
    if (!$user->hasRole('Super Admin')) {
        abort(403, 'Unauthorized.');
       
    }
    $user_id=auth()->id();
    $event=Event::where('user_id',$user_id)->where('id',$id)->first();
    $public_id=$event->public_id;
    cloudinary()->destroy($public_id);

    $event->delete();
    
    return redirect()->route('event.index')->withSuccess('event added successfull');
}




}
