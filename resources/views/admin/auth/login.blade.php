@extends('layouts.user')

@section('title', 'Admin Login - Prediksi Harga Bawang Merah')

@section('content')
<section class="min-h-screen bg-gradient-to-br from-primary-50 via-white to-accent-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 transition-colors duration-300">
    <div class="max-w-md w-full space-y-8">
        <!-- Logo Section -->
        <div class="text-center animate-fade-in">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-primary-500 to-accent-600 rounded-2xl shadow-lg mb-6 animate-float">
                <i class="fas fa-user-shield text-white text-3xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">
                Admin Login
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-300">
                Masuk ke dashboard admin Anda
            </p>
            <div class="mt-4 flex items-center justify-center space-x-2">
                <div class="w-2 h-2 bg-primary-500 rounded-full animate-pulse"></div>
                <div class="w-2 h-2 bg-accent-500 rounded-full animate-pulse delay-100"></div>
                <div class="w-2 h-2 bg-primary-500 rounded-full animate-pulse delay-200"></div>
            </div>
        </div>
        
        <!-- Login Card -->
        <div class="card p-8 lg:p-10 animate-fade-in-up delay-300">
            <!-- Success Alert -->
            @if(session('success'))
                <div id="success-alert" class="mb-6 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 rounded-xl p-4 flex items-start gap-3 animate-slide-in">
                    <div class="flex-shrink-0 w-8 h-8 bg-green-100 dark:bg-green-800 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-green-600 dark:text-green-300 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ session('success') }}</p>
                    </div>
                    <button onclick="closeAlert('success-alert')" class="flex-shrink-0 text-green-400 hover:text-green-600 dark:hover:text-green-300 transition-colors">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>
            @endif
            
            <!-- Error Alert -->
            @if ($errors->any())
                <div id="error-alert" class="mb-6 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-xl p-4 flex items-start gap-3 animate-slide-in">
                    <div class="flex-shrink-0 w-8 h-8 bg-red-100 dark:bg-red-800 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-300 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-red-800 dark:text-red-200 mb-2">Terjadi kesalahan:</p>
                        <ul class="text-sm text-red-700 dark:text-red-300 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="flex items-center gap-2">
                                    <div class="w-1.5 h-1.5 bg-red-400 rounded-full"></div>
                                    {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <button onclick="closeAlert('error-alert')" class="flex-shrink-0 text-red-400 hover:text-red-600 dark:hover:text-red-300 transition-colors">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>
            @endif
            
            <!-- Login Form -->
            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Username/Email Field -->
                <div class="space-y-3">
                    <label for="login" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        <i class="fas fa-user mr-2 text-primary-500"></i>
                        Username atau Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-envelope text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <input 
                            id="login" 
                            name="login" 
                            type="text" 
                            value="{{ old('login') }}"
                            placeholder="Masukkan username atau email"
                            class="w-full pl-12 pr-4 py-4 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-600 focus:border-primary-500 dark:focus:border-primary-400 transition-all duration-300 text-lg font-medium shadow-sm hover:shadow-md"
                            required
                        />
                    </div>
                </div>
                
                <!-- Password Field -->
                <div class="space-y-3">
                    <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        <i class="fas fa-lock mr-2 text-primary-500"></i>
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-key text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <input 
                            id="password" 
                            name="password" 
                            type="password" 
                            placeholder="••••••••"
                            class="w-full pl-12 pr-12 py-4 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-600 focus:border-primary-500 dark:focus:border-primary-400 transition-all duration-300 text-lg font-medium shadow-sm hover:shadow-md"
                            required
                        />
                        <button 
                            type="button" 
                            onclick="togglePassword('password')"
                            class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors"
                        >
                            <i id="password-eye-open" class="fas fa-eye hidden"></i>
                            <i id="password-eye-closed" class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <div class="pt-4">
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-primary-600 to-accent-600 hover:from-primary-700 hover:to-accent-700 text-white py-4 px-6 rounded-xl font-semibold shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98] focus:outline-none focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-600 text-lg group"
                    >
                        <span class="flex items-center justify-center gap-3">
                            <i class="fas fa-sign-in-alt group-hover:translate-x-1 transition-transform duration-300"></i>
                            Masuk ke Dashboard
                        </span>
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Back to Home -->
        <div class="text-center animate-fade-in-up delay-500">
            <a href="{{ route('user.index') }}" class="inline-flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-300 group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform duration-300"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const eyeOpen = document.getElementById(inputId + '-eye-open');
    const eyeClosed = document.getElementById(inputId + '-eye-closed');
    
    if (input.type === 'password') {
        input.type = 'text';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    } else {
        input.type = 'password';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    }
}

function closeAlert(alertId) {
    const alert = document.getElementById(alertId);
    if (alert) {
        alert.style.transform = 'translateX(100%)';
        alert.style.opacity = '0';
        setTimeout(() => {
            alert.remove();
        }, 300);
    }
}

// Auto close alerts after 5 seconds
setTimeout(() => {
    const alerts = document.querySelectorAll('[id$="-alert"]');
    alerts.forEach(alert => {
        if (alert) {
            closeAlert(alert.id);
        }
    });
}, 5000);

// Add loading state to form submission
document.querySelector('form').addEventListener('submit', function(e) {
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = `
        <span class="flex items-center justify-center gap-3">
            <i class="fas fa-spinner animate-spin"></i>
            Memproses...
        </span>
    `;
    submitBtn.disabled = true;
    
    // Re-enable if there's an error (page doesn't redirect)
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 3000);
});
</script>
@endpush
@endsection
