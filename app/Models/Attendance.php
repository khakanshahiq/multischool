<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;
    public function schoolclasses(){

        return $this->belongsTo(Schoolclass::class,'class_id','id');
        
        }
        public function students(){

            return $this->belongsTo(User::class,'student_id','id');
            
            }
            // User.php (User model)

public function assignClass() {
    // Assuming there's a 'class_id' column in the users table that relates to the 'id' column in the classes table
    return $this->belongsTo(Schoolclass::class, 'class_id','id');
}

}
