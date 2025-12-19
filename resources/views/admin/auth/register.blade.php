@extends('layouts.user')

@section('title', 'Admin Register - Prediksi Harga Bawang Merah')

@section('content')
<section class="min-h-screen bg-gradient-to-br from-primary-50 via-white to-accent-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 transition-colors duration-300">
    <div class="max-w-md w-full space-y-8">
        <!-- Logo Section -->
        <div class="text-center animate-fade-in">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-primary-500 to-accent-600 rounded-2xl shadow-lg mb-6 animate-float">
                <i class="fas fa-user-plus text-white text-3xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">
                Register Admin
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-300">
                Buat akun admin baru untuk mengakses sistem
            </p>
            <div class="mt-4 flex items-center justify-center space-x-2">
                <div class="w-2 h-2 bg-primary-500 rounded-full animate-pulse"></div>
                <div class="w-2 h-2 bg-accent-500 rounded-full animate-pulse delay-100"></div>
                <div class="w-2 h-2 bg-primary-500 rounded-full animate-pulse delay-200"></div>
            </div>
        </div>
        
        <!-- Register Card -->
        <div class="card p-8 lg:p-10 animate-fade-in-up delay-300">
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
            
            <!-- Register Form -->
            <form action="{{ route('admin.register.post') }}" method="POST" class="space-y-5">
                @csrf
                
                <!-- Username Field -->
                <div class="space-y-3">
                    <label for="username" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        <i class="fas fa-user mr-2 text-primary-500"></i>
                        Username
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-at text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <input 
                            id="username" 
                            name="username" 
                            type="text" 
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            class="w-full pl-12 pr-4 py-4 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-600 focus:border-primary-500 dark:focus:border-primary-400 transition-all duration-300 text-lg font-medium shadow-sm hover:shadow-md"
                            required
                        />
                    </div>
                </div>
                
                <!-- Full Name Field -->
                <div class="space-y-3">
                    <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        <i class="fas fa-id-card mr-2 text-primary-500"></i>
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-user-circle text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <input 
                            id="name" 
                            name="name" 
                            type="text" 
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            class="w-full pl-12 pr-4 py-4 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-600 focus:border-primary-500 dark:focus:border-primary-400 transition-all duration-300 text-lg font-medium shadow-sm hover:shadow-md"
                            required
                        />
                    </div>
                </div>
                
                <!-- Email Field -->
                <div class="space-y-3">
                    <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        <i class="fas fa-envelope mr-2 text-primary-500"></i>
                        Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-mail-bulk text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <input 
                            id="email" 
                            name="email" 
                            type="email" 
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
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
                    <!-- Password Strength Indicator -->
                    <div class="mt-3">
                        <div class="flex space-x-1">
                            <div id="strength-1" class="h-2 w-1/4 bg-gray-200 dark:bg-gray-600 rounded-full transition-all duration-200"></div>
                            <div id="strength-2" class="h-2 w-1/4 bg-gray-200 dark:bg-gray-600 rounded-full transition-all duration-200"></div>
                            <div id="strength-3" class="h-2 w-1/4 bg-gray-200 dark:bg-gray-600 rounded-full transition-all duration-200"></div>
                            <div id="strength-4" class="h-2 w-1/4 bg-gray-200 dark:bg-gray-600 rounded-full transition-all duration-200"></div>
                        </div>
                        <p id="strength-text" class="text-xs text-gray-500 dark:text-gray-400 mt-2">Kekuatan password</p>
                    </div>
                </div>
                
                <!-- Confirm Password Field -->
                <div class="space-y-3">
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        <i class="fas fa-shield-alt mr-2 text-primary-500"></i>
                        Konfirmasi Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <i class="fas fa-check-double text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <input 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            type="password" 
                            placeholder="••••••••"
                            class="w-full pl-12 pr-12 py-4 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-600 focus:border-primary-500 dark:focus:border-primary-400 transition-all duration-300 text-lg font-medium shadow-sm hover:shadow-md"
                            required
                        />
                        <button 
                            type="button" 
                            onclick="togglePassword('password_confirmation')"
                            class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors"
                        >
                            <i id="password_confirmation-eye-open" class="fas fa-eye hidden"></i>
                            <i id="password_confirmation-eye-closed" class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <div class="pt-6">
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-primary-600 to-accent-600 hover:from-primary-700 hover:to-accent-700 text-white py-4 px-6 rounded-xl font-semibold shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98] focus:outline-none focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-600 text-lg group"
                    >
                        <span class="flex items-center justify-center gap-3">
                            <i class="fas fa-user-plus group-hover:scale-110 transition-transform duration-300"></i>
                            Daftar Sekarang
                        </span>
                    </button>
                </div>
            </form>
            
            <!-- Divider -->
            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400 font-medium">
                        Sudah punya akun?
                    </span>
                </div>
            </div>
            
            <!-- Login Link -->
            <div class="text-center">
                <a href="{{ route('admin.login') }}" class="inline-flex items-center justify-center gap-2 text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 font-semibold transition-colors duration-300 group">
                    <i class="fas fa-sign-in-alt group-hover:scale-110 transition-transform duration-300"></i>
                    Masuk ke Akun Existing
                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                </a>
            </div>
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

// Password strength checker
document.getElementById('password').addEventListener('input', function(e) {
    const password = e.target.value;
    const strength = checkPasswordStrength(password);
    updatePasswordStrength(strength);
});

function checkPasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    
    return Math.min(strength, 4);
}

function updatePasswordStrength(strength) {
    const indicators = ['strength-1', 'strength-2', 'strength-3', 'strength-4'];
    const text = document.getElementById('strength-text');
    const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500'];
    const labels = ['Sangat Lemah', 'Lemah', 'Sedang', 'Kuat'];
    
    // Reset all indicators
    indicators.forEach(id => {
        const element = document.getElementById(id);
        element.className = 'h-2 w-1/4 bg-gray-200 dark:bg-gray-600 rounded-full transition-all duration-200';
    });
    
    // Update active indicators
    for (let i = 0; i < strength; i++) {
        const element = document.getElementById(indicators[i]);
        element.className = `h-2 w-1/4 ${colors[strength - 1]} rounded-full transition-all duration-200`;
    }
    
    // Update text
    if (strength > 0) {
        text.textContent = labels[strength - 1];
        text.className = `text-xs mt-2 ${strength < 3 ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400'}`;
    } else {
        text.textContent = 'Kekuatan password';
        text.className = 'text-xs text-gray-500 dark:text-gray-400 mt-2';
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
