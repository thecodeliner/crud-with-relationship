<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classes;
use App\Models\Student;

class ClassesController extends Controller
{
    public function index(){
        
        $classes = Classes::latest()->paginate(10);
        return view ('classes.index', compact('classes'));
    }
    
    public function create(){
        return view ('classes.create');
    }
    
    public function store(Request $request){
        
       $validated = $request->validate([
            
            'name' => 'required|string|max:255',
            'instructor' => 'required|string|max:255',
            'schedule_days' => 'required|array|min:1',
            'schedule_days.*' => 'in:Mon,Tue,Wed,Thu,Fri,Sat,Sun' ,
            'schedule_time' => 'required|date_format:H:i',
            'description' => 'nullable|string|max:1000',
            
            
            ]);
            
            Classes::create([
            'name' => $validated['name'],
            'instructor' => $validated['instructor'],
            'schedule_days' => $validated['schedule_days'],
            'schedule_time' => $validated['schedule_time'],
            'description' => $validated['description'],
            ]);
                
                return redirect()->back()->with('success', 'Class created successfully!');
    }
    
    public function details($id){
        $classes = Classes::findOrFail($id);
        return view ('classes.details', compact('classes'));
    }
    
    public function assign(){
        
        $classes = Classes::all();
        $students = Student::all();
        
        return view ('classes.assign', compact('classes', 'students'));
    }
    
    public function assignStudent(Request $request)
    {
        $request->validate([
            'class_id'   => 'required|exists:classes,id',
            'student_id'=> 'required|exists:students,id',
        ]);

        $student = Student::findOrFail($request->student_id);

        // মূল assign কাজটা
        $student->class_id = $request->class_id;
        $student->save();

        return back()->with('success','Student assigned successfully');
    }
    
    public function students($id){
        $classes = Classes::with('students')->findOrFail($id);
        return view ('classes.students', compact('classes'));
    }
}
