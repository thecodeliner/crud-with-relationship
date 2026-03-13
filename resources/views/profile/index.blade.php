@extends('layouts.app')
@section('content')
  <!-- Page Content -->
        <main class="flex-1 p-6">
            <!-- Breadcrumb -->
            <div class="mb-4 text-sm text-gray-600">
                <a href="students-list.html" class="hover:text-indigo-600">Students</a> / 
                <a href="student-details.html" class="hover:text-indigo-600">{{$profile->student->name}}</a> / 
                <span class="text-gray-900 font-medium">Profile</span>
            </div>

            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Student Profile</h3>
                            <p class="text-sm text-gray-500 mt-1">One-to-One relation record</p>
                        </div>
                        <a href="profile-form.html" class="px-4 py-2 bg-indigo-100 text-indigo-700 text-sm rounded-md hover:bg-indigo-200 transition font-medium">
                            Edit Profile
                        </a>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-6 pb-6 border-b border-gray-100">
                            <div class="w-16 h-16 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-2xl font-bold mr-4">AS</div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900">{{$profile->student->name}}</h4>
                                <p class="text-gray-500">{{$profile->student->email}}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Phone Number</label>
                                <p class="text-gray-900 font-semibold text-lg">{{$profile->phone}}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Date of Birth</label>
                                <p class="text-gray-900 font-semibold text-lg">{{$profile->dob}}</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-500 mb-1">Address</label>
                                <p class="text-gray-900 font-semibold text-lg">{{$profile->address}}</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-500 mb-1">Bio</label>
                                <div class="bg-gray-50 p-4 rounded-md text-gray-700 border border-gray-100">
                                    {{$profile->bio}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                        <a href="student-details.html" class="text-sm text-gray-600 hover:text-indigo-600 font-medium">&larr; Back to Student Details</a>
                    </div>
                </div>
            </div>
        </main>
@endsection