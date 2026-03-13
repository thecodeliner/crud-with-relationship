@extends('layouts.app')
@section('content')
<main class="flex-1 p-6">
            <!-- Breadcrumb -->
            <div class="mb-4 text-sm text-gray-600">
                <a href="students-list.html" class="hover:text-indigo-600">Home</a> / <span class="text-gray-900 font-medium">Students List</span>
            </div>

            <!-- Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">All Students</h3>
                    <a href="#" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700 transition shadow-sm">
                        + Add Student
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500 tracking-wider">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Name</th>
                                <th class="px-6 py-4 font-semibold">Email</th>
                                <th class="px-6 py-4 font-semibold text-center">Profile Status</th>
                                <th class="px-6 py-4 font-semibold text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <!-- Row 1 -->
                            @foreach ($students as $student)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold mr-3">AS</div>
                                        <span class="font-medium text-gray-800">{{$student->name}}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{$student->email}}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($student->profile)
                                    <!-- Profile exists -->
                                    <span class="px-3 py-1 bg-green-100 text-green-700 text-sm rounded-full">
                                       Created
                                    </span>
                                    @else
                                    <!-- No profile -->
                                    <span class="px-3 py-1 bg-red-100 text-red-700 text-sm rounded-full">
                                        Not Created
                                    </span>
                                    @endif
                                    
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{route('student.show', $student->id)}}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm mr-3">View</a>
                                </td>
                            </tr>
                           @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        @endsection