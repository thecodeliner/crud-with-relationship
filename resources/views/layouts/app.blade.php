<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">

<div class="flex h-screen overflow-hidden">
    <!-- sidebar -->
    @include('layouts.partials.sidebar')
    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-y-auto">
        <!-- Top Navbar -->
       @include('layouts.partials.header')

        <!-- Page Content -->
        @yield('content')
        
        @include('components.simple-toast')
    </div>
</div>
<!-- Minimal Script to make Checkbox UI Interactive -->
<script>
    // This simple script adds a class to the parent label when checkbox is checked
    // purely for visual feedback (Tailwind peer modifier alternative for older browsers or specific styling)
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if(this.checked) {
                this.parentElement.classList.add('bg-indigo-100', 'border-indigo-500');
                this.parentElement.querySelector('span').classList.add('text-indigo-700');
            } else {
                this.parentElement.classList.remove('bg-indigo-100', 'border-indigo-500');
                this.parentElement.querySelector('span').classList.remove('text-indigo-700');
            }
        });
    });
</script>
</body>
</html>