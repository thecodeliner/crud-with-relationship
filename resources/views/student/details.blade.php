 @extends('layouts.app')
@section('content')
  <!-- Page Content -->
        <main class="flex-1 p-6">
            <!-- Breadcrumb -->
            <div class="mb-4 text-sm text-gray-600">
                <a href="students-list.html" class="hover:text-indigo-600">Students</a> / <span class="text-gray-900 font-medium">Alice Smith</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Student Basic Info -->
                <div class="lg:col-span-2 bg-white rounded-lg shadow-md overflow-hidden">
                   
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-6">
                            <div class="w-20 h-20 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-3xl font-bold mr-6">AS</div>
                            <div>
                                <h4 class="text-2xl font-bold text-gray-900">{{$student->name}}</h4>
                                <p class="text-gray-500">{{$student->email}}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div class="bg-gray-50 p-4 rounded-md">
                                <span class="block text-gray-500 mb-1">Student ID</span>
                                <span class="font-semibold text-gray-800">#STU-{{$student->id}}</span>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-md">
                                <span class="block text-gray-500 mb-1">Joined Date</span>
                                <span class="font-semibold text-gray-800">{{$student->created_at->format('d M Y')}}</span>
                            </div>
                        </div>
                    </div>
                   
                </div>

                <!-- Profile Relationship Card -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900">Profile Status</h3>
                    </div>
                    <div class="p-6 text-center">
                        <!-- If Profile Exists -->
                        <div class="mb-4">
                            <span class="inline-block px-4 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-700">Active</span>
                        </div>
                        <p class="text-gray-600 mb-6 text-sm">This student has a profile record.</p>
                        <a href="{{route('profile.index', $student->id)}}" class="block w-full px-4 py-2 bg-indigo-600 text-white text-center rounded-md hover:bg-indigo-700 transition shadow-sm">
                            View Profile
                        </a>
                    </div>
                    
                    <!-- Alternative: If No Profile 
                    <div class="p-6 text-center">
                        <div class="mb-4">
                            <span class="inline-block px-4 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-700">Missing</span>
                        </div>
                        <p class="text-gray-600 mb-6 text-sm">No profile found for this student.</p>
                        <a href="profile-form.html" class="block w-full px-4 py-2 bg-green-600 text-white text-center rounded-md hover:bg-green-700 transition shadow-sm">
                            Create Profile
                        </a>
                    </div>
                    -->
                </div>
            </div>
        </main>
        @endsection