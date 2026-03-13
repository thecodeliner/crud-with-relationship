@extends('layouts.app')
@section('content')
        <!-- Page Content -->
        <main class="flex-1 p-6">
            <!-- Breadcrumb -->
            <div class="mb-4 text-sm text-gray-600">
                <a href="classes-list.html" class="hover:text-indigo-600">Classes</a> / 
                <span class="text-gray-900 font-medium">Create New</span>
            </div>

            <div class="max-w-3xl mx-auto">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Class Details</h3>
                        <p class="text-sm text-gray-500 mt-1">Define a new class for students to enroll in.</p>
                    </div>
                    
                    <form action="{{route('classes.store')}}" method="POST" class="p-6 space-y-6">
                        @csrf
                        <!-- Class Name -->
                        <div>
                            <label for="class_name" class="block text-sm font-medium text-gray-700 mb-1">Class Name</label>
                            <input type="text" id="name" name="name" placeholder="e.g. Mathematics 101" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>

                       
                        <!-- Instructor -->
                        <div>
                            <label for="instructor" class="block text-sm font-medium text-gray-700 mb-1">Instructor Name</label>
                            <input type="text" id="instructor" name="instructor" placeholder="Dr. Sarah Connor" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                         <!-- Schedule Section (Updated) -->
                        <div class="border-t border-gray-100 pt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Schedule</label>
                            
                            <div class="space-y-4">
                                <!-- Days Checkboxes -->
                                <div>
                                    <p class="text-xs text-gray-500 mb-2 uppercase tracking-wide">Select Days</p>
                                    <div class="grid grid-cols-4 sm:grid-cols-7 gap-2">
                                        <!-- Mon -->
                                        <label class="flex items-center justify-center p-3 bg-gray-50 rounded-lg cursor-pointer border border-gray-200 hover:border-indigo-300 transition peer-checked:bg-indigo-100">
                                            <input type="checkbox" name="schedule_days[]" value="Mon" class="sr-only peer">
                                            <span class="text-sm font-medium text-gray-700 peer-checked:text-indigo-700">Mon</span>
                                        </label>
                                        <!-- Tue -->
                                        <label class="flex items-center justify-center p-3 bg-gray-50 rounded-lg cursor-pointer border border-gray-200 hover:border-indigo-300 transition">
                                            <input type="checkbox" name="schedule_days[]" value="Tue" class="sr-only peer">
                                            <span class="text-sm font-medium text-gray-700 peer-checked:text-indigo-700">Tue</span>
                                        </label>
                                        <!-- Wed -->
                                        <label class="flex items-center justify-center p-3 bg-gray-50 rounded-lg cursor-pointer border border-gray-200 hover:border-indigo-300 transition">
                                            <input type="checkbox" name="schedule_days[]" value="Wed" class="sr-only peer">
                                            <span class="text-sm font-medium text-gray-700 peer-checked:text-indigo-700">Wed</span>
                                        </label>
                                        <!-- Thu -->
                                        <label class="flex items-center justify-center p-3 bg-gray-50 rounded-lg cursor-pointer border border-gray-200 hover:border-indigo-300 transition">
                                            <input type="checkbox" name="schedule_days[]" value="Thu" class="sr-only peer">
                                            <span class="text-sm font-medium text-gray-700 peer-checked:text-indigo-700">Thu</span>
                                        </label>
                                        <!-- Fri -->
                                        <label class="flex items-center justify-center p-3 bg-gray-50 rounded-lg cursor-pointer border border-gray-200 hover:border-indigo-300 transition">
                                            <input type="checkbox" name="schedule_days[]" value="Fri" class="sr-only peer">
                                            <span class="text-sm font-medium text-gray-700 peer-checked:text-indigo-700">Fri</span>
                                        </label>
                                        <!-- Sat -->
                                        <label class="flex items-center justify-center p-3 bg-gray-50 rounded-lg cursor-pointer border border-gray-200 hover:border-indigo-300 transition">
                                            <input type="checkbox" name="schedule_days[]" value="Sat" class="sr-only peer">
                                            <span class="text-sm font-medium text-gray-700 peer-checked:text-indigo-700">Sat</span>
                                        </label>
                                        <!-- Sun -->
                                        <label class="flex items-center justify-center p-3 bg-gray-50 rounded-lg cursor-pointer border border-gray-200 hover:border-indigo-300 transition">
                                            <input type="checkbox" name="schedule_days[]" value="Sun" class="sr-only peer">
                                            <span class="text-sm font-medium text-gray-700 peer-checked:text-indigo-700">Sun</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Time Dropdown -->
                                <div>
                                    <p class="text-xs text-gray-500 mb-2 uppercase tracking-wide">Select Time</p>
                                    <select name="schedule_time" id="time" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                                        <option value="">-- Select Time --</option>
                                        <!-- 8 AM to 10 PM -->
                                        <option value="08:00">08:00 AM</option>
                                        <option value="09:00">09:00 AM</option>
                                        <option value="10:00">10:00 AM</option>
                                        <option value="11:00">11:00 AM</option>
                                        <option value="12:00">12:00 PM</option>
                                        <option value="13:00">01:00 PM</option>
                                        <option value="14:00">02:00 PM</option>
                                        <option value="15:00">03:00 PM</option>
                                        <option value="16:00">04:00 PM</option>
                                        <option value="17:00">05:00 PM</option>
                                        <option value="18:00">06:00 PM</option>
                                        <option value="19:00">07:00 PM</option>
                                        <option value="20:00">08:00 PM</option>
                                        <option value="21:00">09:00 PM</option>
                                        <option value="22:00">10:00 PM</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                            <textarea id="description" name="description" rows="3" placeholder="Brief description of the course..." class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100 mt-6">
                            <a href="classes-list.html" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition text-sm">Cancel</a>
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition text-sm shadow-sm">
                                Create Class
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
@endsection
