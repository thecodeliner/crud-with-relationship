@extends('layouts.app')
@section('content')
     <!-- Page Content -->
        <main class="flex-1 p-6">
            <!-- Breadcrumb -->
            <div class="mb-4 text-sm text-gray-600">
                <a href="classes-list.html" class="hover:text-indigo-600">Classes</a> / <span class="text-gray-900 font-medium">Mathematics 101</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Class Info -->
                <div class="lg:col-span-2 bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">Class Information</h3>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Active</span>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-6">
                            <div class="w-14 h-14 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl mr-4">
                                M
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900">{{$classes->name}}</h4>
                                
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            
                            <div class="bg-gray-50 p-4 rounded-md">
                                <span class="block text-gray-500 mb-1">Schedule</span>
                                <span class="font-semibold text-gray-800">{{ implode(', ', $classes->schedule_days)}}</span>
                                                                          
                            </div>
                            <div class="bg-gray-50 p-4 rounded-md">
                                <span class="block text-gray-500 mb-1">Instructor</span>
                                <span class="font-semibold text-gray-800">{{$classes->instructor}}</span>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-md">
                                <span class="block text-gray-500 mb-1">Schedule Time</span>
                                <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($classes->schedule_time)->format('h:i A')}}</span>
                                                                          
                            </div>
                            <div class="bg-gray-50 p-4 rounded-md">
                                <span class="block text-gray-500 mb-1">Description</span>
                                <span class="font-semibold text-gray-800">{{$classes->description}}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions Card -->
                <div class="space-y-6">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="p-6 border-b border-gray-200 bg-gray-50">
                            <h3 class="text-lg font-semibold text-gray-900">Relations</h3>
                        </div>
                        <div class="p-6 text-center">
                            <p class="text-gray-600 mb-4 text-sm">Manage students assigned to this class.</p>
                            <a href="{{route('classes.students', $classes->id)}}" class="block w-full px-4 py-2 bg-indigo-600 text-white text-center rounded-md hover:bg-indigo-700 transition shadow-sm mb-3">
                                View Students
                            </a>
                            <a href="assign-student.html" class="block w-full px-4 py-2 bg-gray-200 text-gray-700 text-center rounded-md hover:bg-gray-300 transition text-sm">
                                + Assign New Student
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
@endsection