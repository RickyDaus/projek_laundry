@extends('layouts.app')

@section('styles')
<style>
    .edit-package-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .edit-package-container::before {
        content: '';
        position: absolute;
        top: -10%;
        right: -15%;
        width: 300px;
        height: 300px;
        background: rgba(243, 156, 18, 0.12);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    .edit-package-container::after {
        content: '';
        position: absolute;
        bottom: -25%;
        left: -10%;
        width: 240px;
        height: 240px;
        background: rgba(78, 205, 196, 0.10);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite reverse;
    }

    .breadcrumb-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        border-left: 4px solid #f39c12;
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
        color: #f39c12;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .breadcrumb-nav a:hover {
        color: #e67e22;
    }

    .breadcrumb-nav .current {
        color: #2d3436;
        font-weight: 600;
    }

    .form-header-card {
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        color: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 20px 40px rgba(253, 160, 133, 0.3);
        position: relative;
        overflow: hidden;
        z-index: 2;
    }

    .form-header-card::before {
        content: '';
        position: absolute;
        top: -20%;
        right: -25%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        animation: float 7s ease-in-out infinite;
    }

    .form-header-card::after {
        content: '';
        position: absolute;
        bottom: -15%;
        left: -15%;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 5s ease-in-out infinite reverse;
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

    .package-info-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem 1.2rem;
        border-radius: 50px;
        font-weight: 600;
        margin-top: 1rem;
        font-size: 0.95rem;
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
        background: linear-gradient(90deg, #f6d365 0%, #fda085 50%, #667eea 100%);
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
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.8rem;
    }

    .current-value {
        background: linear-gradient(135deg, #fff8e7 0%, #fef5e7 100%);
        border: 1px solid #f6d365;
        border-radius: 8px;
        padding: 0.8rem 1rem;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        color: #495057;
    }

    .current-label {
        font-weight: 600;
        color: #f39c12;
        margin-bottom: 0.3rem;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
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
        border-color: #f39c12;
        background: white;
        box-shadow: 0 0 0 3px rgba(243, 156, 18, 0.1);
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
        color: #f39c12;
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
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        color: white;
        border-color: #f39c12;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(243, 156, 18, 0.3);
    }

    .type-label:hover {
        border-color: #f39c12;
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
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        border: none;
        border-radius: 50px;
        padding: 1rem 2.5rem;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 8px 20px rgba(253, 160, 133, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 180px;
        justify-content: center;
    }

    .btn-primary-custom:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 15px 35px rgba(253, 160, 133, 0.4);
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

    .btn-danger-custom {
        background: linear-gradient(135deg, #ff7675 0%, #d63031 100%);
        border: none;
        border-radius: 50px;
        padding: 1rem 2rem;
        color: white;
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

    .btn-danger-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(214, 48, 49, 0.3);
        color: white;
        text-decoration: none;
    }

    .form-changes {
        background: linear-gradient(135deg, #fff3cd 0%, #fef9e7 100%);
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 2rem;
        border-left: 4px solid #f39c12;
    }

    .changes-title {
        color: #856404;
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .changes-info {
        color: #856404;
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 0;
    }

    .price-comparison {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 10px;
        margin-top: 0.5rem;
    }

    .old-price {
        text-decoration: line-through;
        color: #dc3545;
        font-weight: 600;
    }

    .new-price {
        color: #28a745;
        font-weight: 700;
        font-size: 1.1rem;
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
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        height: 100%;
        width: 100%;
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

    .package-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-item {
        background: linear-gradient(135deg, #f8f9ff 0%, #e8f2ff 100%);
        padding: 1rem;
        border-radius: 12px;
        text-align: center;
        border-left: 4px solid #f39c12;
    }

    .stat-label {
        font-size: 0.8rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.3rem;
    }

    .stat-value {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2d3436;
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
        .btn-secondary-custom,
        .btn-danger-custom {
            width: 100%;
            max-width: 300px;
        }

        .package-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="edit-package-container">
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
                <span class="current">Edit Paket</span>
            </nav>
        </div>

        <!-- Form Header -->
        <div class="form-header-card">
            <div class="form-header-content">
                <div class="form-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <h1 class="form-title">Edit Paket Layanan</h1>
                <p class="form-subtitle">Perbarui informasi paket untuk meningkatkan layanan</p>
                <span class="package-info-badge">
                    <i class="fas fa-box me-2"></i>
                    ID: #{{ str_pad($package->id, 3, '0', STR_PAD_LEFT) }}
                </span>
            </div>
        </div>

        <!-- Package Stats -->
        <div class="package-stats">
            <div class="stat-item">
                <div class="stat-label">Paket Aktif Sejak</div>
                <div class="stat-value">{{ $package->created_at->format('d M Y') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Terakhir Diubah</div>
                <div class="stat-value">{{ $package->updated_at->format('d M Y') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Status Paket</div>
                <div class="stat-value">Aktif</div>
            </div>
        </div>

        <!-- Main Form -->
        <div class="form-card">
            <!-- Progress Bar -->
            <div class="form-progress">
                <div class="form-progress-bar" id="progressBar"></div>
            </div>

            <form method="POST" action="{{ route('packages.update', $package->id) }}" id="editPackageForm">
                @csrf @method('PUT')
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            <span class="label-icon">
                                <i class="fas fa-tag"></i>
                            </span>
                            Nama Paket
                        </label>
                        <div class="current-label">Nama Saat Ini:</div>
                        <div class="current-value">{{ $package->name }}</div>
                        <input 
                            type="text" 
                            name="name" 
                            class="form-input" 
                            id="packageName"
                            value="{{ old('name', $package->name) }}"
                            placeholder="Masukkan nama paket baru"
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
                        <div class="current-label">Harga Saat Ini:</div>
                        <div class="current-value">Rp {{ number_format($package->price, 0, ',', '.') }}</div>
                        <div class="price-input-wrapper">
                            <span class="price-prefix">Rp</span>
                            <input 
                                type="number" 
                                name="price" 
                                class="form-input price-input" 
                                id="packagePrice"
                                value="{{ old('price', $package->price) }}"
                                placeholder="Masukkan harga baru"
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
                    <div class="current-label">Tipe Saat Ini:</div>
                    <div class="current-value">
                        {{ ucfirst($package->type) }} 
                        @if($package->type == 'kiloan')
                            - Per kilogram ⚖️
                        @elseif($package->type == 'satuan')
                            - Per item/pieces 👕
                        @elseif($package->type == 'express')
                            - Layanan cepat ⚡
                        @endif
                    </div>
                    <div class="type-selector">
                        <div class="type-option">
                            <input type="radio" id="kiloan" name="type" value="kiloan" {{ old('type', $package->type) == 'kiloan' ? 'checked' : '' }} required>
                            <label for="kiloan" class="type-label">
                                <span class="type-icon">⚖️</span>
                                <span class="type-name">Kiloan</span>
                                <span class="type-desc">Per kilogram</span>
                            </label>
                        </div>
                        <div class="type-option">
                            <input type="radio" id="satuan" name="type" value="satuan" {{ old('type', $package->type) == 'satuan' ? 'checked' : '' }} required>
                            <label for="satuan" class="type-label">
                                <span class="type-icon">👕</span>
                                <span class="type-name">Satuan</span>
                                <span class="type-desc">Per item/pieces</span>
                            </label>
                        </div>
                        <div class="type-option">
                            <input type="radio" id="express" name="type" value="express" {{ old('type', $package->type) == 'express' ? 'checked' : '' }} required>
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
                    <div class="current-label">Deskripsi Saat Ini:</div>
                    <div class="current-value">{{ $package->description ?: 'Tidak ada deskripsi' }}</div>
                    <textarea 
                        name="description" 
                        class="form-input form-textarea" 
                        id="packageDescription"
                        placeholder="Perbarui deskripsi layanan..."
                    >{{ old('description', $package->description) }}</textarea>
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
                        Update Paket
                    </button>
                    <a href="{{ url('packages') }}" class="btn-secondary-custom">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                    <button type="button" class="btn-danger-custom" onclick="confirmDelete()">
                        <i class="fas fa-trash"></i>
                        Hapus Paket
                    </button>
                </div>
            </form>

            <!-- Changes Info -->
            <div class="form-changes">
                <h4 class="changes-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    Dampak Perubahan Paket
                </h4>
                <p class="changes-info">
                    <strong>Perubahan nama paket:</strong> Akan mempengaruhi transaksi baru dan laporan mendatang.<br>
                    <strong>Perubahan harga:</strong> Hanya berlaku untuk transaksi baru, tidak mempengaruhi transaksi yang sudah ada.<br>
                    <strong>Perubahan tipe:</strong> Pastikan tipe sesuai dengan cara penghitungan yang diinginkan.<br>
                    <strong>Menghapus paket:</strong> Paket akan dihapus permanen, pastikan tidak ada transaksi aktif yang menggunakan paket ini.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Delete Form -->
<form id="deleteForm" method="POST" action="{{ route('packages.destroy', $package->id) }}" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editPackageForm');
    const nameInput = document.getElementById('packageName');
    const priceInput = document.getElementById('packagePrice');
    const typeRadios = document.querySelectorAll('input[name="type"]');
    const descriptionInput = document.getElementById('packageDescription');
    const progressBar = document.getElementById('progressBar');

    // Original values for comparison
    const originalName = @json($package->name);
    const originalPrice = {{ $package->price }};
    const originalType = @json($package->type);
    const originalDescription = @json($package->description ?? '');

    // Update progress bar based on changes made
    function updateProgress() {
        // For edit form, always show full progress since form is already filled
        progressBar.style.width = '100%';
    }

    // Add event listeners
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

    // Initialize textarea height
    descriptionInput.style.height = 'auto';
    descriptionInput.style.height = (descriptionInput.scrollHeight) + 'px';

    // Initialize progress
    updateProgress();
});

function confirmDelete() {
    if (confirm('Apakah Anda yakin ingin menghapus paket "' + @json($package->name) + '"? Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data yang terkait dengan paket ini.')) {
        document.getElementById('deleteForm').submit();
    }
}