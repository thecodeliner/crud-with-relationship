<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Classes;
use App\Models\Profile;

class StudentController extends Controller
{
    public function index(Request $request){
        
        $students = Student::with('Profile')->paginate(10);
        return view ('student.index', compact('students'));
        
    }
    
   
    
     public function show($id){
        $student = Student::findOrFail($id);
        return view ('student.details', compact('student'));
    }
    
      public function create(){
        $classes = Classes::all();  
        return view ('student.create', compact('classes'));
    }
    
    public function store(Request $request){
        
        $validated = $request->validate([
            
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'password' => 'required|confirmed|min:4',
            'class_id' => 'required|exists:classes,id',
            ]);
            
            Student::create([
                
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['name']),
                'class_id' => $validated['class_id'],
                ]);
                
        return redirect()->back()->with('success', 'Students added successfully.');        
        
    }
}
