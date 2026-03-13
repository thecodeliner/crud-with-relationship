@extends('layouts.app')
@section('content')
 <!-- Page Content -->
        <main class="flex-1 p-6">
            <!-- Breadcrumb -->
            <div class="mb-4 text-sm text-gray-600">
                <a href="students-list.html" class="hover:text-indigo-600">Students</a> / 
                <span class="text-gray-900 font-medium">Create Profile</span>
            </div>

            <div class="max-w-3xl mx-auto">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Create New Profile</h3>
                        <p class="text-sm text-gray-500 mt-1">Assign a profile to an existing student (One-to-One)</p>
                    </div>
                    <form action="{{route('profile.store')}}" method="POST" class="p-6 space-y-6">
                        @csrf
                        <!-- Student Selection (Simulating Foreign Key) -->
                        <div>
                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">Select Student</label>
                            <select id="student_id" name="student_id" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Select Student --</option>
                                @foreach($students as $student)
                                <option value="{{$student->id}}">{{$student->name}} -> {{$student->email}}</option>
                               
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-gray-500">This dropdown represents the Foreign Key relationship.</p>
                        </div>

                        <div class="border-t border-gray-100 pt-6">
                            <h4 class="font-medium text-gray-800 mb-4">Profile Details</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Phone -->
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                    <input type="text" id="phone" name="phone" placeholder="+1 (555) 000-0000" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <!-- DOB -->
                                <div>
                                    <label for="dob" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                                    <input type="date" id="dob" name="dob" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <!-- Address -->
                                <div class="md:col-span-2">
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                    <input type="text" id="address" name="address" placeholder="123 Street Name, City" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <!-- Bio -->
                                <div class="md:col-span-2">
                                    <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                                    <textarea id="bio" name="bio" rows="4" placeholder="Write a short bio..." class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4">
                            <a href="students-list.html" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition text-sm">Cancel</a>
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition text-sm shadow-sm">Save Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
@endsection
