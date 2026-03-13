<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Profile;

class ProfileController extends Controller
{
    public function index(Student $student){
        $student->load('profile');
        if (!$student->profile) {
        return view('profile.noProfile', compact('student'));
    }
       return view('profile.index', [
            'profile' => $student->profile,
            'student' => $student
        ]);
    }
    
     public function create(){
        $students = Student::all(); 
        return view ('profile.create', compact('students'));
    }
    
    
   
    
    public function store(Request $request){
        
       $validated = $request->validate([
                'phone'      => 'required','string','max:20',
                'dob'        => 'required','date',
                'address'    => 'required','string','max:255',
                'bio'        => 'required','string',

                'student_id' => [
                    'required',
                    'exists:students,id',
                    'unique:profiles,student_id'
                ],
                ]);
        Profile::create($validated);
        
        return redirect()->back()->with('success', 'Profile created successfully.');
    }
}
