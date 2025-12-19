@extends('layouts.user')

@section('title', 'Prediksi Harga - Prediksi Harga Bawang Merah')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-primary-600 via-accent-600 to-secondary-700 text-white overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.3"><circle cx="30" cy="30" r="2"/></g></svg>');"></div>
    </div>

    <!-- Floating Elements -->
    <div class="absolute top-20 left-20 w-4 h-4 bg-white/20 rounded-full animate-float"></div>
    <div class="absolute top-40 right-32 w-6 h-6 bg-white/15 rounded-full animate-float delay-300"></div>
    <div class="absolute bottom-32 left-1/4 w-3 h-3 bg-white/25 rounded-full animate-float delay-700"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium mb-8 animate-bounce-in">
                <i class="fas fa-brain mr-2"></i>
                Prediksi Menggunakan Simple Regresi Linear
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 animate-fade-in-up leading-loose">
                <span class="block">Prediksi Harga</span>
                <span class="block bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent leading-normal">
                    Bawang Merah
                </span>
            </h1>

            <p class="text-xl sm:text-2xl text-white/90 mb-12 max-w-3xl mx-auto leading-relaxed animate-fade-in-up delay-300">
                Masukkan bulan dan tahun yang ingin diprediksi untuk mendapatkan estimasi harga bawang merah yang akurat
            </p>
        </div>
    </div>
</section>

<!-- Prediction Form Section -->
<section class="py-16 lg:py-20 bg-white dark:bg-gray-900 transition-colors duration-300">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Alert Messages -->
        @if(session('success'))
        <div class="mb-8 p-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 rounded-xl animate-fade-in">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-green-800 dark:text-green-200 font-medium">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-8 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-xl animate-fade-in">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-red-800 dark:text-red-200 font-medium">
                        {{ session('error') }}
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Prediction Form -->
        <div class="card p-8 lg:p-12 animate-fade-in-up">
            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-accent-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-calculator text-white text-3xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                    Form Prediksi Harga
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-300">
                    Pilih bulan dan masukkan tahun untuk mendapatkan prediksi harga bawang merah
                </p>
            </div>

            <form id="predictionForm" class="space-y-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Month Selection -->
                    <div class="relative">
                        <label for="bulan" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                            <i class="fas fa-calendar-alt mr-2 text-primary-500"></i>
                            Pilih Bulan
                        </label>
                        <div class="relative">
                            <select name="bulan" id="bulan" required
                                    class="w-full px-4 py-4 pr-12 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-primary-300 focus:border-primary-500 dark:bg-gray-700 dark:text-white transition-all duration-300 text-lg font-medium appearance-none bg-white dark:bg-gray-700 shadow-sm hover:shadow-md">
                                <option value="">-- Pilih Bulan --</option>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400 dark:text-gray-500 transition-transform duration-200"></i>
                            </div>
                        </div>
                        <div id="bulanError" class="mt-2 text-sm text-red-600 dark:text-red-400 hidden">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            <span></span>
                        </div>
                    </div>

                    <!-- Year Input -->
                    <div class="relative">
                        <label for="tahun" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                            <i class="fas fa-calendar mr-2 text-primary-500"></i>
                            Masukkan Tahun
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   name="tahun" 
                                   id="tahun" 
                                   required
                                   min="2000" 
                                   max="2050"
                                   placeholder="Contoh: {{ date('Y') }}"
                                   class="w-full px-4 py-4 pr-12 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-4 focus:ring-primary-300 focus:border-primary-500 dark:bg-gray-700 dark:text-white transition-all duration-300 text-lg font-medium bg-white dark:bg-gray-700 shadow-sm hover:shadow-md">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                <i class="fas fa-hashtag text-gray-400 dark:text-gray-500"></i>
                            </div>
                        </div>
                        <div id="tahunError" class="mt-2 text-sm text-red-600 dark:text-red-400 hidden">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            <span></span>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center pt-4">
                    <button type="submit" id="submitBtn" class="inline-flex items-center justify-center px-8 py-4 text-lg bg-gradient-to-r from-primary-600 to-accent-600 text-white dark:text-white font-semibold rounded-xl hover:from-primary-700 hover:to-accent-700 focus:outline-none focus:ring-4 focus:ring-primary-300 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 group">
                        <i class="fas fa-brain mr-3"></i>
                        <span id="submitText">Hitung Prediksi</span>
                        <i class="fas fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform duration-300"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Prediction Result Section -->
        <div id="predictionResult" class="mt-8 hidden animate-fade-in-up">
            <div class="card p-8 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 border-2 border-blue-200 dark:border-blue-700">
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-chart-line text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                        Hasil Prediksi
                    </h3>
                    <div id="predictionPeriod" class="text-lg text-gray-600 dark:text-gray-300 mb-4"></div>
                    <div id="predictionPrice" class="text-4xl font-bold text-blue-600 dark:text-blue-400 mb-6"></div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-blue-200 dark:border-gray-600">
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                            Prediksi ini dihitung menggunakan metode regresi linear berdasarkan data historis harga bawang merah dengan perhitungan yang sama seperti Excel.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-16 lg:py-20 bg-gray-50 dark:bg-gray-800 transition-colors duration-300">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-4">
        Cara Kerja Prediksi
      </h2>
      <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
        Sistem prediksi menggunakan metode regresi linear untuk menganalisis pola harga historis
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
      <!-- Step 1 -->
      <div class="p-6 text-center rounded-2xl bg-white dark:bg-gray-900 shadow-md hover:shadow-lg card card-hover animate-fade-in-up transition-colors duration-300">
        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-database text-white text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Analisis Data</h3>
        <p class="text-gray-600 dark:text-gray-300 font-medium leading-relaxed">
          Sistem menganalisis data historis harga bawang merah dan mengelompokkannya berdasarkan periode bulanan untuk mendapatkan pola yang akurat.
        </p>
      </div>

      <!-- Step 2 -->
      <div class="p-6 text-center rounded-2xl bg-white dark:bg-gray-900 shadow-md hover:shadow-lg card card-hover animate-fade-in-up transition-colors duration-300">
        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-calculator text-white text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Perhitungan Regresi</h3>
        <p class="text-gray-600 dark:text-gray-300 font-medium leading-relaxed">
          Menggunakan metode regresi linear dengan perhitungan integer yang presisi untuk menghitung koefisien dan membuat model prediksi berdasarkan tren data historis.
        </p>
      </div>

      <!-- Step 3 -->
      <div class="p-6 text-center rounded-2xl bg-white dark:bg-gray-900 shadow-md hover:shadow-lg card card-hover animate-fade-in-up transition-colors duration-300">
        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-chart-line text-white text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Hasil Prediksi</h3>
        <p class="text-gray-600 dark:text-gray-300 font-medium leading-relaxed">
          Sistem menghasilkan prediksi harga untuk periode yang diminta berdasarkan model yang telah dibuat dari data historis dengan akurasi tinggi.
        </p>
      </div>
    </div>
  </div>
</section>


@push('scripts')
<style>
/* Custom dropdown styling */
select {
    background-image: none !important;
}

select:focus + .absolute .fa-chevron-down {
    transform: rotate(180deg);
}

select option {
    padding: 12px 16px;
    font-size: 16px;
    font-weight: 500;
}

/* Enhanced hover and focus effects for both select and input */
select:hover, input[type="number"]:hover {
    border-color: #3b82f6;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
}

select:focus, input[type="number"]:focus {
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1), 0 4px 12px rgba(59, 130, 246, 0.15);
}

/* Dark mode enhancements */
.dark select:hover, .dark input[type="number"]:hover {
    border-color: #60a5fa;
    box-shadow: 0 4px 12px rgba(96, 165, 250, 0.15);
}

.dark select:focus, .dark input[type="number"]:focus {
    box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.1), 0 4px 12px rgba(96, 165, 250, 0.15);
}

/* Smooth transitions for all interactive elements */
select, input[type="number"], .fa-chevron-down, .fa-hashtag {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Custom scrollbar for dropdown options */
select {
    scrollbar-width: thin;
    scrollbar-color: #3b82f6 #f1f5f9;
}

select::-webkit-scrollbar {
    width: 6px;
}

select::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

select::-webkit-scrollbar-thumb {
    background: #3b82f6;
    border-radius: 3px;
}

select::-webkit-scrollbar-thumb:hover {
    background: #2563eb;
}

/* Number input styling */
input[type="number"]::-webkit-outer-spin-button,
input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input[type="number"] {
    -moz-appearance: textfield;
}


/* Force button text color */
#submitBtn {
    color: white !important;
}

.dark #submitBtn {
    color: white !important;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('predictionForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const resultSection = document.getElementById('predictionResult');
    const predictionPeriod = document.getElementById('predictionPeriod');
    const predictionPrice = document.getElementById('predictionPrice');

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Clear previous errors
        clearErrors();
        
        // Get form data
        const formData = new FormData(form);
        
        // Show loading state
        showLoading();
        
        try {
            const response = await fetch('{{ route("user.prediksi.proses") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                                   document.querySelector('input[name="_token"]').value
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                showResult(data.data);
            } else {
                showError(data.message);
            }
        } catch (error) {
            showError('Terjadi kesalahan saat memproses prediksi. Silakan coba lagi.');
        } finally {
            hideLoading();
        }
    });

    function showLoading() {
        submitBtn.disabled = true;
        submitText.textContent = 'Menghitung...';
        submitBtn.querySelector('.fa-brain').classList.add('animate-spin');
    }

    function hideLoading() {
        submitBtn.disabled = false;
        submitText.textContent = 'Hitung Prediksi';
        submitBtn.querySelector('.fa-brain').classList.remove('animate-spin');
    }

    function showResult(data) {
        predictionPeriod.textContent = `Periode: ${data.period}`;
        predictionPrice.textContent = data.formatted_price;
        
        resultSection.classList.remove('hidden');
        resultSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function showError(message) {
        // Create and show error alert
        const alertDiv = document.createElement('div');
        alertDiv.className = 'mb-8 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-xl animate-fade-in';
        alertDiv.innerHTML = `
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-red-800 dark:text-red-200 font-medium">${message}</p>
                </div>
            </div>
        `;
        
        form.parentNode.insertBefore(alertDiv, form);
        
        // Remove alert after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }

    function clearErrors() {
        // Remove existing error alerts
        const existingAlerts = document.querySelectorAll('.bg-red-50, .bg-red-900\\/30');
        existingAlerts.forEach(alert => alert.remove());
        
        // Hide field errors
        document.getElementById('bulanError').classList.add('hidden');
        document.getElementById('tahunError').classList.add('hidden');
    }
});
</script>
@endpush
@endsection
