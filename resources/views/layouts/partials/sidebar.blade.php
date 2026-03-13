<!-- Sidebar -->
<aside class="w-64 bg-slate-800 text-white flex-shrink-0 hidden md:flex flex-col">
    <!-- Logo Area -->
    <div class="p-6 border-b border-slate-700">
        <h1 class="text-2xl font-bold text-indigo-400">Laravel Relations</h1>
        <p class="text-slate-400 text-sm mt-1">Practice UI</p>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 mt-6 overflow-y-auto">
        
        <!-- One-to-One Section -->
        <div>
            <div class="px-6 mb-2 text-xs uppercase text-slate-500 tracking-wider font-semibold">
                One-to-One
            </div>
            
            <!-- Students Links -->
            <div class="mb-2">
                <a href="{{ route('student.index') }}"
                   class="flex items-center px-6 py-2.5 text-slate-300 hover:bg-slate-700 hover:text-white transition duration-150
                   {{ request()->routeIs('student.index') ? 'bg-slate-900 text-white border-l-4 border-indigo-500' : '' }}">
            
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
            
                    Students List
                </a>
                <a href="{{ route('student.create') }}" 
                class="flex items-center px-6 py-2.5 text-slate-300 hover:bg-slate-700 hover:text-white transition duration-150
                   {{ request()->routeIs('student.create') ? 'bg-slate-900 text-white border-l-4 border-indigo-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    Add Student
                </a>
            </div>

            <!-- Profile Links -->
            <div class="mb-4">
                <a href="{{ route('profile.create') }}" 
                class="flex items-center px-6 py-2.5 text-slate-300 hover:bg-slate-700 hover:text-white transition duration-150
                   {{ request()->routeIs('profile.create') ? 'bg-slate-900 text-white border-l-4 border-indigo-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    Create Profile
                </a>
            </div>
        </div>

        <div class="border-t border-slate-700 mx-4 my-4"></div>

        <!-- One-to-Many Section -->
        <div>
            <div class="px-6 mb-2 text-xs uppercase text-slate-500 tracking-wider font-semibold">
                One-to-Many
            </div>
            
            <!-- Classes Links -->
            <div class="mb-2">
                <a href="{{ route('classes.index') }}" 
                class="flex items-center px-6 py-2.5 text-slate-300 hover:bg-slate-700 hover:text-white transition duration-150
                   {{ request()->routeIs('classes.index') ? 'bg-slate-900 text-white border-l-4 border-indigo-500' : '' }}">
                    <!-- Active State Classes: bg-slate-900 text-white border-l-4 border-indigo-500 -->
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Classes List
                </a>
                <a href="{{ route('classes.create') }}" 
                class="flex items-center px-6 py-2.5 text-slate-300 hover:bg-slate-700 hover:text-white transition duration-150
                   {{ request()->routeIs('classes.create') ? 'bg-slate-900 text-white border-l-4 border-indigo-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Create Class
                </a>
            </div>

            <!-- Assignments -->
            <div>
                <a href="{{ route('classes.assign') }}" 
                class="flex items-center px-6 py-2.5 text-slate-300 hover:bg-slate-700 hover:text-white transition duration-150
                   {{ request()->routeIs('classes.assign') ? 'bg-slate-900 text-white border-l-4 border-indigo-500' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Assign Student
                </a>
            </div>
        </div>
    </nav>

    <!-- Footer / User Profile -->
    <div class="p-4 border-t border-slate-700">
        <div class="flex items-center">
            <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold text-sm">AD</div>
            <div class="ml-3">
                <p class="text-sm font-medium text-white">Admin User</p>
                <p class="text-xs text-slate-400">admin@laravel.test</p>
            </div>
        </div>
    </div>
</aside>
