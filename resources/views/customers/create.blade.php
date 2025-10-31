@extends('layouts.app')

@section('styles')
<style>
    .create-customer-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .create-customer-container::before {
        content: '';
        position: absolute;
        top: -12%;
        right: -8%;
        width: 280px;
        height: 280px;
        background: rgba(102, 126, 234, 0.15);
        border-radius: 50%;
        animation: float 9s ease-in-out infinite;
    }

    .create-customer-container::after {
        content: '';
        position: absolute;
        bottom: -22%;
        left: -12%;
        width: 220px;
        height: 220px;
        background: rgba(118, 75, 162, 0.12);
        border-radius: 50%;
        animation: float 7s ease-in-out infinite reverse;
    }

    .breadcrumb-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        border-left: 4px solid #667eea;
        position: relative;
        z-index: 2;
    }

    .breadcrumb-nav {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #636e72;
        font-size: 0.95rem;
        margin: 0;
    }

    .breadcrumb-nav a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .breadcrumb-nav a:hover {
        color: #764ba2;
    }

    .breadcrumb-nav .current {
        color: #2d3436;
        font-weight: 600;
    }

    .form-header-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
        z-index: 2;
    }

    .form-header-card::before {
        content: '';
        position: absolute;
        top: -35%;
        right: -25%;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    .form-header-card::after {
        content: '';
        position: absolute;
        bottom: -25%;
        left: -15%;
        width: 130px;
        height: 130px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite reverse;
    }

    .form-header-content {
        position: relative;
        z-index: 3;
        text-align: center;
    }

    .form-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1.5rem;
    }

    .form-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .form-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        margin: 0;
    }

    .form-card {
        background: white;
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        position: relative;
        z-index: 2;
        overflow: hidden;
        max-width: 700px;
        margin: 0 auto;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #a29bfe 100%);
    }

    .form-group {
        margin-bottom: 2rem;
        position: relative;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .form-label {
        display: block;
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 0.8rem;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .label-icon {
        width: 24px;
        height: 24px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.8rem;
    }

    .form-input {
        width: 100%;
        padding: 1rem 1.2rem;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #fafbfc;
        position: relative;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .form-textarea {
        min-height: 120px;
        resize: vertical;
        font-family: inherit;
    }

    .input-hint {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .button-group {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 3rem;
        flex-wrap: wrap;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 50px;
        padding: 1rem 2.5rem;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 180px;
        justify-content: center;
    }

    .btn-primary-custom:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-secondary-custom {
        background: white;
        border: 2px solid #e9ecef;
        border-radius: 50px;
        padding: 1rem 2rem;
        color: #6c757d;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 140px;
        justify-content: center;
    }

    .btn-secondary-custom:hover {
        border-color: #6c757d;
        color: #495057;
        transform: translateY(-2px);
        text-decoration: none;
        background: #f8f9fa;
    }

    .form-tips {
        background: linear-gradient(135deg, #e8e5ff 0%, #f0edff 100%);
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 2rem;
        border-left: 4px solid #667eea;
    }

    .tips-title {
        color: #2d3436;
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .tips-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .tip-item {
        background: rgba(255, 255, 255, 0.7);
        padding: 1rem;
        border-radius: 10px;
        font-size: 0.9rem;
    }

    .tip-title {
        font-weight: 600;
        color: #2d3436;
        margin-bottom: 0.3rem;
    }

    .form-progress {
        background: #f8f9fa;
        border-radius: 10px;
        height: 6px;
        margin-bottom: 2rem;
        overflow: hidden;
        position: relative;
    }

    .form-progress-bar {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        height: 100%;
        width: 0%;
        transition: width 0.3s ease;
        border-radius: 10px;
    }

    .required-mark {
        color: #ff6b6b;
        font-weight: 700;
        margin-left: 0.2rem;
    }

    .optional-badge {
        font-size: 0.75rem;
        background: #e9ecef;
        padding: 0.2rem 0.6rem;
        border-radius: 20px;
        color: #6c757d;
        font-weight: 600;
        margin-left: 0.5rem;
    }

    @keyframes float {
        0%, 100% { 
            transform: translateY(0px) rotate(0deg); 
        }
        50% { 
            transform: translateY(-15px) rotate(3deg); 
        }
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    .form-input.error {
        border-color: #ff6b6b;
        background: #fff5f5;
        animation: shake 0.5s ease-in-out;
    }

    .error-message {
        color: #ff6b6b;
        font-size: 0.85rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    @media (max-width: 768px) {
        .form-card {
            padding: 2rem 1.5rem;
            margin: 0 1rem;
        }

        .form-title {
            font-size: 1.8rem;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .button-group {
            flex-direction: column;
            align-items: center;
        }

        .btn-primary-custom, 
        .btn-secondary-custom {
            width: 100%;
            max-width: 300px;
        }

        .tips-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="create-customer-container">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb-card">
            <nav class="breadcrumb-nav">
                <a href="{{ url('dashboard') }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ route('customers.index') }}">
                    <i class="fas fa-users"></i> Kelola Pelanggan
                </a>
                <i class="fas fa-chevron-right"></i>
                <span class="current">Tambah Pelanggan Baru</span>
            </nav>
        </div>

        <!-- Form Header -->
        <div class="form-header-card">
            <div class="form-header-content">
                <div class="form-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1 class="form-title">Tambah Pelanggan Baru</h1>
                <p class="form-subtitle">Daftarkan pelanggan baru untuk mulai melayani transaksi laundry</p>
            </div>
        </div>

        <!-- Main Form -->
        <div class="form-card">
            <!-- Progress Bar -->
            <div class="form-progress">
                <div class="form-progress-bar" id="progressBar"></div>
            </div>

            <form method="POST" action="{{ route('customers.store') }}" id="customerForm">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">
                        <span class="label-icon">
                            <i class="fas fa-user"></i>
                        </span>
                        Nama Lengkap
                        <span class="required-mark">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-input" 
                        id="customerName"
                        placeholder="Contoh: Ahmad Hidayat"
                        required
                        autocomplete="off"
                        value="{{ old('name') }}"
                    >
                    <div class="input-hint">
                        <i class="fas fa-info-circle"></i>
                        Masukkan nama lengkap pelanggan sesuai identitas
                    </div>
                    @error('name')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            <span class="label-icon">
                                <i class="fas fa-phone"></i>
                            </span>
                            Nomor Telepon
                            <span class="required-mark">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="phone" 
                            class="form-input" 
                            id="customerPhone"
                            placeholder="08123456789"
                            required
                            value="{{ old('phone') }}"
                        >
                        <div class="input-hint">
                            <i class="fas fa-info-circle"></i>
                            Nomor telepon aktif untuk konfirmasi pesanan
                        </div>
                        @error('phone')
                            <div class="error-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <span class="label-icon">
                                <i class="fas fa-envelope"></i>
                            </span>
                            Email
                            <span class="optional-badge">Opsional</span>
                        </label>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-input" 
                            id="customerEmail"
                            placeholder="contoh@email.com"
                            value="{{ old('email') }}"
                        >
                        <div class="input-hint">
                            <i class="fas fa-info-circle"></i>
                            Email untuk notifikasi dan komunikasi
                        </div>
                        @error('email')
                            <div class="error-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <span class="label-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </span>
                        Alamat Lengkap
                        <span class="required-mark">*</span>
                    </label>
                    <textarea 
                        name="address" 
                        class="form-input form-textarea" 
                        id="customerAddress"
                        placeholder="Masukkan alamat lengkap termasuk RT/RW, kelurahan, kecamatan, dan kota..."
                        required
                    >{{ old('address') }}</textarea>
                    <div class="input-hint">
                        <i class="fas fa-info-circle"></i>
                        Alamat detail untuk pengiriman atau pengambilan laundry
                    </div>
                    @error('address')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-primary-custom">
                        <i class="fas fa-save"></i>
                        Simpan Pelanggan
                    </button>
                    <a href="{{ route('customers.index') }}" class="btn-secondary-custom">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </form>

            <!-- Tips Section -->
            <div class="form-tips">
                <h4 class="tips-title">
                    <i class="fas fa-lightbulb"></i>
                    Tips Menambahkan Pelanggan
                </h4>
                <div class="tips-grid">
                    <div class="tip-item">
                        <div class="tip-title">📝 Data Akurat</div>
                        Pastikan semua informasi pelanggan benar dan lengkap
                    </div>
                    <div class="tip-item">
                        <div class="tip-title">📞 Nomor Aktif</div>
                        Gunakan nomor telepon yang aktif untuk konfirmasi
                    </div>
                    <div class="tip-item">
                        <div class="tip-title">🏠 Alamat Detail</div>
                        Alamat lengkap memudahkan layanan antar-jemput
                    </div>
                    <div class="tip-item">
                        <div class="tip-title">✉️ Email Opsional</div>
                        Email berguna untuk notifikasi otomatis
                    </div>
                    <div class="tip-item">
                        <div class="tip-title">🔐 Data Aman</div>
                        Semua data pelanggan tersimpan dengan aman
                    </div>
                    <div class="tip-item">
                        <div class="tip-title">⚡ Proses Cepat</div>
                        Pelanggan terdaftar langsung bisa bertransaksi
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('customerForm');
    const nameInput = document.getElementById('customerName');
    const phoneInput = document.getElementById('customerPhone');
    const emailInput = document.getElementById('customerEmail');
    const addressInput = document.getElementById('customerAddress');
    const progressBar = document.getElementById('progressBar');

    // Update progress bar based on form completion
    function updateProgress() {
        let filledFields = 0;
        const totalFields = 3; // Required fields only (name, phone, address)

        if (nameInput.value.trim()) filledFields++;
        if (phoneInput.value.trim()) filledFields++;
        if (addressInput.value.trim()) filledFields++;

        const progress = (filledFields / totalFields) * 100;
        progressBar.style.width = progress + '%';
    }

    // Add event listeners for progress tracking
    nameInput.addEventListener('input', updateProgress);
    phoneInput.addEventListener('input', updateProgress);
    addressInput.addEventListener('input', updateProgress);

    // Format phone number (remove non-numeric characters)
    phoneInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^\d]/g, '');
    });

    // Form validation
    form.addEventListener('submit', function(e) {
        let isValid = true;

        // Remove existing error classes
        document.querySelectorAll('.form-input').forEach(input => {
            input.classList.remove('error');
        });

        // Validate name
        if (nameInput.value.trim().length < 3) {
            nameInput.classList.add('error');
            isValid = false;
        }

        // Validate phone
        const phonePattern = /^[0-9]{10,15}$/;
        if (!phonePattern.test(phoneInput.value.trim())) {
            phoneInput.classList.add('error');
            isValid = false;
        }

        // Validate email (if filled)
        if (emailInput.value.trim()) {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(emailInput.value.trim())) {
                emailInput.classList.add('error');
                isValid = false;
            }
        }

        // Validate address
        if (addressInput.value.trim().length < 10) {
            addressInput.classList.add('error');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    // Auto-resize textarea
    addressInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    // Capitalize first letter of name
    nameInput.addEventListener('blur', function() {
        const words = this.value.trim().split(' ');
        const capitalized = words.map(word => {
            if (word.length > 0) {
                return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
            }
            return word;
        }).join(' ');
        this.value = capitalized;
    });

    // Initialize progress
    updateProgress();
});
</script>
@endsection