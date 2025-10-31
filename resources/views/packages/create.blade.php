@extends('layouts.app')

@section('styles')
<style>
    .create-package-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .create-package-container::before {
        content: '';
        position: absolute;
        top: -12%;
        right: -8%;
        width: 280px;
        height: 280px;
        background: rgba(78, 205, 196, 0.15);
        border-radius: 50%;
        animation: float 9s ease-in-out infinite;
    }

    .create-package-container::after {
        content: '';
        position: absolute;
        bottom: -22%;
        left: -12%;
        width: 220px;
        height: 220px;
        background: rgba(102, 126, 234, 0.12);
        border-radius: 50%;
        animation: float 7s ease-in-out infinite reverse;
    }

    .breadcrumb-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        border-left: 4px solid #4ecdc4;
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
        color: #4ecdc4;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .breadcrumb-nav a:hover {
        color: #44bd87;
    }

    .breadcrumb-nav .current {
        color: #2d3436;
        font-weight: 600;
    }

    .form-header-card {
        background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
        color: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 20px 40px rgba(78, 205, 196, 0.3);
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
        background: linear-gradient(90deg, #4ecdc4 0%, #44bd87 50%, #667eea 100%);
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
        background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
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
        border-color: #4ecdc4;
        background: white;
        box-shadow: 0 0 0 3px rgba(78, 205, 196, 0.1);
        transform: translateY(-2px);
    }

    .form-textarea {
        min-height: 120px;
        resize: vertical;
        font-family: inherit;
    }

    .form-select {
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.8rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 3rem;
        appearance: none;
    }

    .input-hint {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .price-input-wrapper {
        position: relative;
    }

    .price-prefix {
        position: absolute;
        left: 1.2rem;
        top: 50%;
        transform: translateY(-50%);
        color: #4ecdc4;
        font-weight: 700;
        font-size: 1rem;
        z-index: 1;
    }

    .price-input {
        padding-left: 3rem;
    }

    .type-selector {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-top: 0.8rem;
    }

    .type-option {
        position: relative;
    }

    .type-option input[type="radio"] {
        position: absolute;
        opacity: 0;
    }

    .type-label {
        display: block;
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 1.2rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .type-option input[type="radio"]:checked + .type-label {
        background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
        color: white;
        border-color: #4ecdc4;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(78, 205, 196, 0.3);
    }

    .type-label:hover {
        border-color: #4ecdc4;
        transform: translateY(-2px);
    }

    .type-icon {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    .type-name {
        display: block;
        font-size: 0.9rem;
        margin-bottom: 0.3rem;
    }

    .type-desc {
        font-size: 0.75rem;
        opacity: 0.8;
    }

    .button-group {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 3rem;
        flex-wrap: wrap;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
        border: none;
        border-radius: 50px;
        padding: 1rem 2.5rem;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 8px 20px rgba(78, 205, 196, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 180px;
        justify-content: center;
    }

    .btn-primary-custom:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 15px 35px rgba(78, 205, 196, 0.4);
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
        background: linear-gradient(135deg, #e8f5e8 0%, #f0f8ff 100%);
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 2rem;
        border-left: 4px solid #44bd87;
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
        background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
        height: 100%;
        width: 0%;
        transition: width 0.3s ease;
        border-radius: 10px;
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

        .type-selector {
            grid-template-columns: 1fr;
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
<div class="create-package-container">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb-card">
            <nav class="breadcrumb-nav">
                <a href="{{ url('dashboard') }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ url('packages') }}">
                    <i class="fas fa-box"></i> Kelola Paket
                </a>
                <i class="fas fa-chevron-right"></i>
                <span class="current">Tambah Paket Baru</span>
            </nav>
        </div>

        <!-- Form Header -->
        <div class="form-header-card">
            <div class="form-header-content">
                <div class="form-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h1 class="form-title">Buat Paket Layanan</h1>
                <p class="form-subtitle">Tambahkan paket layanan baru untuk memperluas penawaran laundry Anda</p>
            </div>
        </div>

        <!-- Main Form -->
        <div class="form-card">
            <!-- Progress Bar -->
            <div class="form-progress">
                <div class="form-progress-bar" id="progressBar"></div>
            </div>

            <form method="POST" action="{{ route('packages.store') }}" id="packageForm">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            <span class="label-icon">
                                <i class="fas fa-tag"></i>
                            </span>
                            Nama Paket
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            class="form-input" 
                            id="packageName"
                            placeholder="Contoh: Cuci Kering Setrika"
                            required
                            autocomplete="off"
                        >
                        <div class="input-hint">
                            <i class="fas fa-info-circle"></i>
                            Gunakan nama yang jelas dan mudah dipahami pelanggan
                        </div>
                        @error('name')
                            <div class="error-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <span class="label-icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </span>
                            Harga
                        </label>
                        <div class="price-input-wrapper">
                            <span class="price-prefix">Rp</span>
                            <input 
                                type="number" 
                                name="price" 
                                class="form-input price-input" 
                                id="packagePrice"
                                placeholder="5000"
                                min="0"
                                step="500"
                                required
                            >
                        </div>
                        <div class="input-hint">
                            <i class="fas fa-info-circle"></i>
                            Masukkan harga dalam Rupiah (tanpa titik atau koma)
                        </div>
                        @error('price')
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
                            <i class="fas fa-layer-group"></i>
                        </span>
                        Tipe Layanan
                    </label>
                    <div class="type-selector">
                        <div class="type-option">
                            <input type="radio" id="kiloan" name="type" value="kiloan" required>
                            <label for="kiloan" class="type-label">
                                <span class="type-icon">⚖️</span>
                                <span class="type-name">Kiloan</span>
                                <span class="type-desc">Per kilogram</span>
                            </label>
                        </div>
                        <div class="type-option">
                            <input type="radio" id="satuan" name="type" value="satuan" required>
                            <label for="satuan" class="type-label">
                                <span class="type-icon">👕</span>
                                <span class="type-name">Satuan</span>
                                <span class="type-desc">Per item/pieces</span>
                            </label>
                        </div>
                        <div class="type-option">
                            <input type="radio" id="express" name="type" value="express" required>
                            <label for="express" class="type-label">
                                <span class="type-icon">⚡</span>
                                <span class="type-name">Express</span>
                                <span class="type-desc">Layanan cepat</span>
                            </label>
                        </div>
                    </div>
                    <div class="input-hint">
                        <i class="fas fa-info-circle"></i>
                        Pilih tipe layanan sesuai dengan cara penghitungan harga
                    </div>
                    @error('type')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <span class="label-icon">
                            <i class="fas fa-align-left"></i>
                        </span>
                        Deskripsi Layanan
                    </label>
                    <textarea 
                        name="description" 
                        class="form-input form-textarea" 
                        id="packageDescription"
                        placeholder="Jelaskan detail layanan, waktu pengerjaan, dan hal-hal penting lainnya..."
                    ></textarea>
                    <div class="input-hint">
                        <i class="fas fa-info-circle"></i>
                        Berikan deskripsi detail tentang layanan untuk membantu pelanggan memahami paket ini
                    </div>
                    @error('description')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-primary-custom">
                        <i class="fas fa-save"></i>
                        Simpan Paket
                    </button>
                    <a href="{{ url('packages') }}" class="btn-secondary-custom">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </form>

            <!-- Tips Section -->
            <div class="form-tips">
                <h4 class="tips-title">
                    <i class="fas fa-lightbulb"></i>
                    Tips Membuat Paket Layanan
                </h4>
                <div class="tips-grid">
                    <div class="tip-item">
                        <div class="tip-title">🏷️ Nama Paket</div>
                        Gunakan nama yang jelas seperti "Cuci Kering Lipat" atau "Setrika Express"
                    </div>
                    <div class="tip-item">
                        <div class="tip-title">💰 Penetapan Harga</div>
                        Riset harga kompetitor dan pertimbangkan biaya operasional
                    </div>
                    <div class="tip-item">
                        <div class="tip-title">⚖️ Tipe Kiloan</div>
                        Cocok untuk layanan cuci reguler dengan perhitungan per kg
                    </div>
                    <div class="tip-item">
                        <div class="tip-title">👕 Tipe Satuan</div>
                        Ideal untuk item khusus seperti jas, gaun, atau tas
                    </div>
                    <div class="tip-item">
                        <div class="tip-title">⚡ Tipe Express</div>
                        Untuk layanan cepat dengan harga premium
                    </div>
                    <div class="tip-item">
                        <div class="tip-title">📝 Deskripsi Detail</div>
                        Jelaskan proses, waktu pengerjaan, dan benefit yang didapat
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('packageForm');
    const nameInput = document.getElementById('packageName');
    const priceInput = document.getElementById('packagePrice');
    const typeRadios = document.querySelectorAll('input[name="type"]');
    const descriptionInput = document.getElementById('packageDescription');
    const progressBar = document.getElementById('progressBar');

    // Update progress bar based on form completion
    function updateProgress() {
        let filledFields = 0;
        const totalFields = 4;

        if (nameInput.value.trim()) filledFields++;
        if (priceInput.value.trim()) filledFields++;
        if (document.querySelector('input[name="type"]:checked')) filledFields++;
        if (descriptionInput.value.trim()) filledFields++;

        const progress = (filledFields / totalFields) * 100;
        progressBar.style.width = progress + '%';
    }

    // Add event listeners for progress tracking
    nameInput.addEventListener('input', updateProgress);
    priceInput.addEventListener('input', updateProgress);
    typeRadios.forEach(radio => radio.addEventListener('change', updateProgress));
    descriptionInput.addEventListener('input', updateProgress);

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

        // Validate price
        if (!priceInput.value || priceInput.value < 0) {
            priceInput.classList.add('error');
            isValid = false;
        }

        // Validate type selection
        if (!document.querySelector('input[name="type"]:checked')) {
            isValid = false;
            // Add visual feedback for radio buttons
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    // Auto-resize textarea
    descriptionInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    // Format price input
    priceInput.addEventListener('input', function() {
        // Remove any non-numeric characters except for the decimal point
        this.value = this.value.replace(/[^\d]/g, '');
    });

    // Initialize progress
    updateProgress();
});
</script>
@endsection