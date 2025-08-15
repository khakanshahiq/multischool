<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classtimetable extends Model
{
    use HasFactory;

    public function schoolclasses(){

        return $this->belongsTo(Schoolclass::class,'class_id','id');
        
        }
        public function subjects(){

            return $this->belongsTo(Subject::class,'subject_id','id');
            
            }
            public function teachers(){

                return $this->belongsTo(Teacher::class,'teacher_id','id');
                
                }

}
