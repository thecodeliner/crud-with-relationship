<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'class_id',
    ];
    
    public function profile(){
        
       return $this->hasOne(Profile::class);
    }
    
     public function classes(){
        
       return $this->belongsTo(Classes::class, 'class_id');
    }
}
