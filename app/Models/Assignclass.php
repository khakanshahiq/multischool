<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignclass extends Model
{
    use HasFactory;
    public function teachers() {
        return $this->belongsTo(User::class,'teacher_id','id');
    }
    
    public function subjects() {
        return $this->belongsTo(Subject::class,'subject_id','id');
    }
    public function schoolclasses(){

        return $this->belongsTo(Schoolclass::class,'class_id','id');
        
        }
        
    public function users(){

        return $this->belongsTo(User::class,'user_id','id');
        
        }

}
