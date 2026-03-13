{{-- resources/views/components/simple-toast.blade.php --}}

{{-- Success Toast --}}
@if(session('success'))
<div id="success-toast" class="fixed top-5 right-5 z-50 animate-fade-in-up">
    <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3 min-w-[300px]">
        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span class="font-medium">{{ session('success') }}</span>
        <button onclick="this.closest('#success-toast').remove()" class="ml-auto hover:opacity-75">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
</div>
@endif

{{-- Error Toast for session('error') --}}
@if(session('error'))
<div id="error-toast" class="fixed top-5 right-5 z-50 animate-fade-in-up">
    <div class="bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3 min-w-[300px]">
        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span class="font-medium">{{ session('error') }}</span>
        <button onclick="this.closest('#error-toast').remove()" class="ml-auto hover:opacity-75">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
</div>
@endif

{{-- Validation Errors Toast --}}
@if($errors->any())
<div id="validation-toast" class="fixed top-5 right-5 z-50 animate-fade-in-up">
    <div class="bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg min-w-[300px]">
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button onclick="this.closest('#validation-toast').remove()" class="ml-auto hover:opacity-75">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
</div>
@endif

<style>
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeOutDown {
    from { opacity: 1; transform: translateY(0); }
    to { opacity: 0; transform: translateY(20px); }
}
.animate-fade-in-up { animation: fadeInUp 0.3s ease-out; }
.animate-fade-out-down { animation: fadeOutDown 0.3s ease-in forwards; }
</style>

<script>
setTimeout(() => {
    ['success-toast','error-toast','validation-toast'].forEach(id => {
        const toast = document.getElementById(id);
        if (toast) {
            toast.classList.remove('animate-fade-in-up');
            toast.classList.add('animate-fade-out-down');
            setTimeout(() => toast.remove(), 300);
        }
    });
}, 3000);
</script>