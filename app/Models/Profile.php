<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'student_id',
        'phone',
        'dob',
        'address',
        'bio',
    ];
    
    public function student(){
        
       return $this->belongsTo(Student::class);
    }
}
