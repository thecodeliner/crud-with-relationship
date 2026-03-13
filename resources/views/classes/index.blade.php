@extends('layouts.app')
@section('content')
        <!-- Page Content -->
        <main class="flex-1 p-6">
            <!-- Breadcrumb -->
            <div class="mb-4 text-sm text-gray-600">
                <a href="students-list.html" class="hover:text-indigo-600">Home</a> / <span class="text-gray-900 font-medium">Classes List</span>
            </div>

            <!-- Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">All Classes</h3>
                    <a href="{{route('classes.create')}}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700 transition shadow-sm">
                        + Add Class
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500 tracking-wider">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Class Name</th>
                                
                                <th class="px-6 py-4 font-semibold text-center">Total Students</th>
                                <th class="px-6 py-4 font-semibold text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <!-- Row 1 -->
                            @foreach($classes as $class)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded bg-indigo-100 text-indigo-600 flex items-center justify-center mr-3">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                        <span class="font-medium text-gray-800">{{$class->name}}</span>
                                    </div>
                                </td>
                               
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">{{$class->students->count()}}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{route('classes.details', $class->id)}}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm mr-3">View</a>
                                </td>
                            </tr>
                            @endforeach
                          
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
@endsection
