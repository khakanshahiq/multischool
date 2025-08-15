<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacherassignclass extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function teachers() {
        return $this->belongsTo(User::class,'teacher_id','id');
    }
    public function schoolclasses(){

        return $this->belongsTo(Schoolclass::class,'class_id','id');
        
        }
        
    public function users(){

        return $this->belongsTo(User::class,'user_id','id');
        
        }
}
