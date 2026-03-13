<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    protected $fillable = [
        'name',
        'instructor',
        'schedule_days',
        'schedule_time',
        'description',
    ];
    
    protected $casts = [
        'schedule_days' => 'array',
        'schedule_time' => 'datetime:H:i',
    ];
    
     public function students(){
        
       return $this->hasMany(Student::class, 'class_id');
    }
}
