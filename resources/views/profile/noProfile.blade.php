@extends('layouts.app')
@section('content')
 <!-- Page Content -->
        <main class="flex-1 p-6">
  

       <div class="max-w-md mx-auto bg-white rounded-lg shadow">
    <h2 class="text-lg font-semibold p-4 border-b">
        Student List
    </h2>

    <!-- If No Profile Exists -->
    <div class="p-6 text-center">
        <div class="mb-4">
            <span class="inline-block px-4 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-700">
                No Profile Created
            </span>
        </div>

        <p class="text-gray-600 mb-6 text-sm">
            None of the students have profiles yet.
        </p>

        <a href="{{route('profile.create')}}" 
           class="inline-block px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition shadow-sm">
           Create Profile
        </a>
    </div>

   
</div>

   

        </main>
@endsection
