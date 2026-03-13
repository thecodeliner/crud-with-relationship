@extends('layouts.app')
@section('content')
    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-y-auto">
        <!-- Top Navbar -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Students List</h2>
                    <p class="text-sm text-gray-500">Class: {{$classes->name}}</p>
                </div>
               
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-6">
            <!-- Breadcrumb -->
            <div class="mb-4 text-sm text-gray-600">
                <a href="classes-list.html" class="hover:text-indigo-600">Classes</a> / 
                <a href="class-details.html" class="hover:text-indigo-600">{{$classes->name}}</a> / 
                <span class="text-gray-900 font-medium">Students</span>
            </div>

            <!-- Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Assigned Students</h3>
                        <p class="text-sm text-gray-500 mt-1">Total: {{$classes->count}} Students (One-to-Many Relation)</p>
                    </div>
                    <a href="assign-student.html" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700 transition shadow-sm">
                        + Assign Student
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500 tracking-wider">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Student Name</th>
                                <th class="px-6 py-4 font-semibold">Email</th>
                                <th class="px-6 py-4 font-semibold text-center">Status</th>
                                <th class="px-6 py-4 font-semibold text-right">Remove</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <!-- Row 1 -->
                            @foreach($classes->students as $student)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold mr-3">AS</div>
                                        <span class="font-medium text-gray-800">{{$student->name}}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{$student->email}}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Active</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button class="text-red-500 hover:text-red-700 font-medium text-sm">Remove</button>
                                </td>
                            </tr>
                          @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4 bg-gray-50 border-t border-gray-100 text-right">
                     <a href="class-details.html" class="text-sm text-gray-600 hover:text-indigo-600 font-medium">&larr; Back to Class Details</a>
                </div>
            </div>
        </main>
@endsection