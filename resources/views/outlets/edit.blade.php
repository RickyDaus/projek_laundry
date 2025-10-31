@extends('layouts.app')

@section('styles')
<style>
    .edit-outlet-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .edit-outlet-container::before {
        content: '';
        position: absolute;
        top: -10%;
        right: -15%;
        width: 280px;
        height: 280px;
        background: rgba(116, 185, 255, 0.1);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    .edit-outlet-container::after {
        content: '';
        position: absolute;
        bottom: -25%;
        left: -10%;
        width: 200px;
        height: 200px;
        background: rgba(78, 205, 196, 0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite reverse;
    }

    .breadcrumb-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        border-left: 4px solid #74b9ff;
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
        color: #74b9ff;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .breadcrumb-nav a:hover {
        color: #0984e3;
    }

    .breadcrumb-nav .current {
        color: #2d3436;
        font-weight: 600;
    }

    .form-header-card {
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
        color: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 20px 40px rgba(116, 185, 255, 0.3);
        position: relative;
        overflow: hidden;
        z-index: 2;
    }

    .form-header-card::before {
        content: '';
        position: absolute;
        top: -20%;
        right: -25%;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        animation: float 7s ease-in-out infinite;
    }

    .form-header-card::after {
        content: '';
        position: absolute;
        bottom: -15%;
        left: -15%;
        width: 120px;
        height: 120px;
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

    .outlet-info-badge {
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
        max-width: 600px;
        margin: 0 auto;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #74b9ff 0%, #0984e3 50%, #667eea 100%);
    }

    .form-group {
        margin-bottom: 2rem;
        position: relative;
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
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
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
        border-color: #74b9ff;
        background: white;
        box-shadow: 0 0 0 3px rgba(116, 185, 255, 0.1);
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

    .current-value {
        background: linear-gradient(135deg, #e8f4fd 0%, #f0f8ff 100%);
        border: 1px solid #d1ecf1;
        border-radius: 8px;
        padding: 0.8rem 1rem;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        color: #495057;
    }

    .current-label {
        font-weight: 600;
        color: #74b9ff;
        margin-bottom: 0.3rem;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .button-group {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 3rem;
        flex-wrap: wrap;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
        border: none;
        border-radius: 50px;
        padding: 1rem 2.5rem;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 8px 20px rgba(116, 185, 255, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 160px;
        justify-content: center;
    }

    .btn-primary-custom:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 15px 35px rgba(116, 185, 255, 0.4);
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

    .form-progress {
        background: #f8f9fa;
        border-radius: 10px;
        height: 6px;
        margin-bottom: 2rem;
        overflow: hidden;
        position: relative;
    }

    .form-progress-bar {
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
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

    @media (max-width: 768px) {
        .form-card {
            padding: 2rem 1.5rem;
            margin: 0 1rem;
        }

        .form-title {
            font-size: 1.8rem;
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

        .breadcrumb-nav {
            font-size: 0.85rem;
        }
    }
</style>
@endsection

@section('content')
<div class="edit-outlet-container">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb-card">
            <nav class="breadcrumb-nav">
                <a href="{{ url('dashboard') }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ url('outlets') }}">
                    <i class="fas fa-store"></i> Kelola Outlet
                </a>
                <i class="fas fa-chevron-right"></i>
                <span class="current">Edit Outlet</span>
            </nav>
        </div>

        <!-- Form Header -->
        <div class="form-header-card">
            <div class="form-header-content">
                <div class="form-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <h1 class="form-title">Edit Outlet</h1>
                <p class="form-subtitle">Perbarui informasi outlet untuk meningkatkan layanan</p>
                <span class="outlet-info-badge">
                    <i class="fas fa-store me-2"></i>
                    ID: #{{ str_pad($outlet->id, 3, '0', STR_PAD_LEFT) }}
                </span>
            </div>
        </div>

        <!-- Main Form -->
        <div class="form-card">
            <!-- Progress Bar -->
            <div class="form-progress">
                <div class="form-progress-bar" id="progressBar"></div>
            </div>

            <form method="POST" action="{{ route('outlets.update', $outlet->id) }}" id="editOutletForm">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label">
                        <span class="label-icon">
                            <i class="fas fa-store"></i>
                        </span>
                        Nama Outlet
                    </label>
                    <div class="current-label">Nama Saat Ini:</div>
                    <div class="current-value">{{ $outlet->name }}</div>
                    <input 
                        type="text" 
                        name="name" 
                        class="form-input" 
                        id="outletName"
                        value="{{ old('name', $outlet->name) }}"
                        placeholder="Masukkan nama outlet baru"
                        required
                        autocomplete="off"
                    >
                    <div class="input-hint">
                        <i class="fas fa-info-circle"></i>
                        Gunakan nama yang mudah diingat dan mencerminkan lokasi outlet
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
                            <i class="fas fa-map-marker-alt"></i>
                        </span>
                        Alamat Lengkap
                    </label>
                    <div class="current-label">Alamat Saat Ini:</div>
                    <div class="current-value">{{ $outlet->address }}</div>
                    <textarea 
                        name="address" 
                        class="form-input form-textarea" 
                        id="outletAddress"
                        placeholder="Masukkan alamat lengkap outlet..."
                        required
                    >{{ old('address', $outlet->address) }}</textarea>
                    <div class="input-hint">
                        <i class="fas fa-info-circle"></i>
                        Sertakan detail alamat agar mudah ditemukan pelanggan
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
                        Update Outlet
                    </button>
                    <a href="{{ url('outlets') }}" class="btn-secondary-custom">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                    <button type="button" class="btn-danger-custom" onclick="confirmDelete()">
                        <i class="fas fa-trash"></i>
                        Hapus Outlet
                    </button>
                </div>
            </form>

            <!-- Changes Info -->
            <div class="form-changes">
                <h4 class="changes-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    Informasi Penting
                </h4>
                <p class="changes-info">
                    <strong>Perubahan nama outlet</strong> akan mempengaruhi laporan dan transaksi yang sudah ada. 
                    <strong>Perubahan alamat</strong> akan memperbarui informasi lokasi untuk pelanggan. 
                    Pastikan data yang dimasukkan sudah benar sebelum menyimpan.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Delete Form -->
<form id="deleteForm" method="POST" action="{{ route('outlets.destroy', $outlet->id) }}" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editOutletForm');
    const nameInput = document.getElementById('outletName');
    const addressInput = document.getElementById('outletAddress');
    const progressBar = document.getElementById('progressBar');

    // Original values for comparison
    const originalName = @json($outlet->name);
    const originalAddress = @json($outlet->address);

    // Update progress bar based on changes made
    function updateProgress() {
        let changes = 0;
        
        if (nameInput.value.trim() !== originalName) changes++;
        if (addressInput.value.trim() !== originalAddress) changes++;

        // Always show full progress for edit form (data is already filled)
        progressBar.style.width = '100%';
    }

    // Add event listeners
    nameInput.addEventListener('input', updateProgress);
    addressInput.addEventListener('input', updateProgress);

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

    // Initialize textarea height
    addressInput.style.height = 'auto';
    addressInput.style.height = (addressInput.scrollHeight) + 'px';
});

function confirmDelete() {
    if (confirm('Apakah Anda yakin ingin menghapus outlet ini? Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data yang terkait dengan outlet ini.')) {
        document.getElementById('deleteForm').submit();
    }
}
</script>
@endsection