<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignassignment extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function subjects() {
        return $this->belongsTo(Subject::class,'subject_id','id');
    }
    public function schoolclasses(){

        return $this->belongsTo(Schoolclass::class,'class_id','id');
        
        }
        
    public function teachers(){

        return $this->belongsTo(User::class,'teacher_id','id');
        
        }

        public function students(){

            return $this->belongsTo(User::class,'student_id','id');
            
            }

}
