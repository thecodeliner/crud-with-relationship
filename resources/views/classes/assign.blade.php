@extends('layouts.app')
@section('content')
     <!-- Page Content -->
        <main class="flex-1 p-6">
            <!-- Breadcrumb -->
            <div class="mb-4 text-sm text-gray-600">
                <a href="classes-list.html" class="hover:text-indigo-600">Classes</a> / 
                <span class="text-gray-900 font-medium">Assign Student</span>
            </div>

            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">New Assignment</h3>
                        <p class="text-sm text-gray-500 mt-1">Assign a student to a class (One-to-Many relation)</p>
                    </div>
                    
                    <form action="{{route('classes.assignStudent')}}" method="POST" class="p-6 space-y-6">
                        <!-- Select Class -->
                        @csrf
                        <div>
                            <label for="class_id" class="block text-sm font-medium text-gray-700 mb-2">Select Class</label>
                            <select id="class_id" name="class_id" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Choose a Class --</option>
                                @foreach($classes as $class)
                                <option value="{{$class->id}}">{{$class->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Select Student -->
                        <div>
                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Select Student</label>
                            <select id="student_id" name="student_id" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Choose a Student --</option>
                                @foreach ($students as $student)
                                <option value="{{$student->id}}">{{$student->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Visualization of Relationship -->
                        <div class="flex items-center justify-center space-x-4 py-4 bg-gray-50 rounded-md border border-gray-200">
                            <div class="text-center">
                                <div class="w-16 h-16 mx-auto rounded-full bg-slate-200 flex items-center justify-center text-slate-600 font-bold mb-2">
                                    S
                                </div>
                                <span class="text-xs font-medium text-gray-600">Student</span>
                            </div>
                            <div class="text-indigo-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </div>
                            <div class="text-center">
                                <div class="w-16 h-16 mx-auto rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold mb-2">
                                    C
                                </div>
                                <span class="text-xs font-medium text-gray-600">Class</span>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4">
                            <a href="classes-list.html" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition text-sm">Cancel</a>
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition text-sm shadow-sm">Assign Student</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
@endsection
