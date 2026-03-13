@extends('layouts.app')
@section('content')
 <!-- Animated Background Blobs -->
    <div class="fixed inset-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-1/3 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <!-- Main Application Container -->
    <main class="w-full max-w-2xl p-4 md:p-6 animate-fade-in">
        
        <!-- Header Section -->
        <header class="mb-8 text-center space-y-2">
            <div class="inline-flex items-center justify-center p-3 bg-white/5 rounded-2xl mb-4 border border-white/10 shadow-lg">
                <i class="fa-solid fa-layer-group text-indigo-400 text-2xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-200 via-white to-indigo-200 tracking-tight">
                ZenTask
            </h1>
            <p id="greeting" class="text-slate-400 text-lg font-light">Focus on what matters.</p>
        </header>

        <!-- Stats & Progress Bar -->
        <div class="glass-panel rounded-2xl p-6 mb-6 relative overflow-hidden group">
            <div class="absolute top-0 left-0 w-full h-1 bg-slate-800">
                <div id="progressBar" class="h-full bg-gradient-to-r from-indigo-500 to-pink-500 transition-all duration-700 ease-out w-0"></div>
            </div>
            
            <div class="flex justify-between items-end mb-2">
                <div>
                    <h2 class="text-2xl font-semibold text-white" id="currentDate">Today</h2>
                    <p class="text-sm text-slate-400 mt-1"><span id="activeCount">0</span> tasks pending</p>
                </div>
                <div class="text-right">
                    <span id="progressText" class="text-3xl font-bold text-indigo-400">0%</span>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Done</p>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="glass-panel rounded-2xl p-2 mb-8 flex items-center gap-2 focus-within:ring-2 focus-within:ring-indigo-500/50 transition-all duration-300">
            <div class="pl-4 text-slate-500">
                <i class="fa-solid fa-plus"></i>
            </div>
            <input type="text" id="taskInput" 
                class="w-full bg-transparent border-none outline-none text-white placeholder-slate-500 h-12 text-lg"
                placeholder="Add a new task..." autocomplete="off">
            <button id="addBtn" 
                class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 transform hover:scale-105 active:scale-95 shadow-lg shadow-indigo-500/20">
                Add
            </button>
        </div>

        <!-- Filters -->
        <div class="flex gap-2 mb-6 overflow-x-auto pb-2 scrollbar-hide">
            <button onclick="filterTasks('all')" class="filter-btn active px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-white/10 text-white border border-white/10" data-filter="all">All</button>
            <button onclick="filterTasks('active')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 transition-colors" data-filter="active">Active</button>
            <button onclick="filterTasks('completed')" class="filter-btn px-4 py-2 rounded-lg text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 transition-colors" data-filter="completed">Completed</button>
        </div>

        <!-- Task List -->
        <ul id="taskList" class="space-y-3 min-h-[200px]">
            <!-- Tasks will be injected here via JS -->
        </ul>

        <!-- Empty State (Hidden by default) -->
        <div id="emptyState" class="hidden flex-col items-center justify-center py-12 text-center animate-fade-in">
            <div class="w-24 h-24 bg-slate-800/50 rounded-full flex items-center justify-center mb-4 border border-white/5">
                <i class="fa-solid fa-clipboard-check text-4xl text-slate-600"></i>
            </div>
            <h3 class="text-xl font-medium text-slate-300">All caught up!</h3>
            <p class="text-slate-500 mt-2">You have no tasks on your list.</p>
        </div>

    </main>

@endsection