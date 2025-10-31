@extends('layouts.app')

@section('styles')
<style>
    .edit-customer-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .edit-customer-container::before {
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

    .edit-customer-container::after {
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

    .customer-badge {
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

    .btn-update-custom {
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

    .btn-update-custom:hover {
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

    .info-card {
        background: linear-gradient(135deg, #e8e5ff 0%, #f0edff 100%);
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border-left: 4px solid #667eea;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .info-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .info-content {
        flex: 1;
    }

    .info-title {
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 0.3rem;
    }

    .info-text {
        font-size: 0.9rem;
        color: #636e72;
        margin: 0;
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

    .change-indicator {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #00b894;
        font-size: 0.9rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .form-input.changed {
        border-color: #00b894;
        background: #f0fff4;
    }

    .form-input.changed + .change-indicator {
        opacity: 1;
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

        .btn-update-custom, 
        .btn-secondary-custom {
            width: 100%;
            max-width: 300px;
        }

        .info-card {
            flex-direction: column;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')
<div class="edit-customer-container">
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
                <span class="current">Edit Pelanggan</span>
            </nav>
        </div>

        <!-- Form Header -->
        <div class="form-header-card">
            <div class="form-header-content">
                <div class="form-icon">
                    <i class="fas fa-user-edit"></i>
                </div>
                <h1 class="form-title">Edit Data Pelanggan</h1>
                <p class="form-subtitle">Perbarui informasi pelanggan {{ $customer->name }}</p>
                <div class="customer-badge">
                    <i class="fas fa-id-card"></i>
                    ID: #{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </div>

        <!-- Main Form -->
        <div class="form-card">
            <!-- Info Card -->
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div class="info-content">
                    <div class="info-title">Perhatian</div>
                    <p class="info-text">Pastikan data yang Anda ubah sudah benar. Perubahan akan langsung tersimpan di database.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('customers.update', $customer->id) }}" id="editCustomerForm">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label">
                        <span class="label-icon">
                            <i class="fas fa-user"></i>
                        </span>
                        Nama Lengkap
                        <span class="required-mark">*</span>
                    </label>
                    <div style="position: relative;">
                        <input 
                            type="text" 
                            name="name" 
                            class="form-input" 
                            id="customerName"
                            value="{{ old('name', $customer->name) }}"
                            data-original="{{ $customer->name }}"
                            required
                            autocomplete="off"
                        >
                        <span class="change-indicator">
                            <i class="fas fa-check-circle"></i> Diubah
                        </span>
                    </div>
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
                        <div style="position: relative;">
                            <input 
                                type="text" 
                                name="phone" 
                                class="form-input" 
                                id="customerPhone"
                                value="{{ old('phone', $customer->phone) }}"
                                data-original="{{ $customer->phone }}"
                                required
                            >
                            <span class="change-indicator">
                                <i class="fas fa-check-circle"></i> Diubah
                            </span>
                        </div>
                        <div class="input-hint">
                            <i class="fas fa-info-circle"></i>
                            Nomor telepon aktif pelanggan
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
                        <div style="position: relative;">
                            <input 
                                type="email" 
                                name="email" 
                                class="form-input" 
                                id="customerEmail"
                                value="{{ old('email', $customer->email) }}"
                                data-original="{{ $customer->email }}"
                            >
                            <span class="change-indicator">
                                <i class="fas fa-check-circle"></i> Diubah
                            </span>
                        </div>
                        <div class="input-hint">
                            <i class="fas fa-info-circle"></i>
                            Email untuk notifikasi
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
                    <div style="position: relative;">
                        <textarea 
                            name="address" 
                            class="form-input form-textarea" 
                            id="customerAddress"
                            data-original="{{ $customer->address }}"
                            required
                        >{{ old('address', $customer->address) }}</textarea>
                        <span class="change-indicator" style="top: 1.5rem;">
                            <i class="fas fa-check-circle"></i> Diubah
                        </span>
                    </div>
                    <div class="input-hint">
                        <i class="fas fa-info-circle"></i>
                        Alamat detail untuk pengiriman atau pengambilan
                    </div>
                    @error('address')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-update-custom">
                        <i class="fas fa-save"></i>
                        Update Data
                    </button>
                    <a href="{{ route('customers.index') }}" class="btn-secondary-custom">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editCustomerForm');
    const inputs = form.querySelectorAll('.form-input');

    // Track changes for each input
    inputs.forEach(input => {
        const originalValue = input.dataset.original || '';
        
        input.addEventListener('input', function() {
            if (this.value.trim() !== originalValue) {
                this.classList.add('changed');
            } else {
                this.classList.remove('changed');
            }
        });
    });

    // Format phone number
    const phoneInput = document.getElementById('customerPhone');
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
        const nameInput = document.getElementById('customerName');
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
        const emailInput = document.getElementById('customerEmail');
        if (emailInput.value.trim()) {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(emailInput.value.trim())) {
                emailInput.classList.add('error');
                isValid = false;
            }
        }

        // Validate address
        const addressInput = document.getElementById('customerAddress');
        if (addressInput.value.trim().length < 10) {
            addressInput.classList.add('error');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    // Auto-resize textarea
    const addressInput = document.getElementById('customerAddress');
    function resizeTextarea() {
        addressInput.style.height = 'auto';
        addressInput.style.height = (addressInput.scrollHeight) + 'px';
    }
    
    addressInput.addEventListener('input', resizeTextarea);
    resizeTextarea(); // Initial resize

    // Capitalize first letter of name
    const nameInput = document.getElementById('customerName');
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
});
</script>
@endsection