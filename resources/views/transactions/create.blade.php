@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('styles')
<style>
    .transaction-create-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .transaction-create-container::before {
        content: '';
        position: absolute;
        top: -10%;
        right: -5%;
        width: 300px;
        height: 300px;
        background: rgba(102, 126, 234, 0.1);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    .transaction-create-container::after {
        content: '';
        position: absolute;
        bottom: -15%;
        left: -8%;
        width: 250px;
        height: 250px;
        background: rgba(118, 75, 162, 0.08);
        border-radius: 50%;
        animation: float 10s ease-in-out infinite reverse;
    }

    .page-header {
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

    .page-header::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -15%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 7s ease-in-out infinite;
    }

    .header-content {
        position: relative;
        z-index: 3;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .header-left {
        flex: 1;
        min-width: 250px;
    }

    .page-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .title-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .page-subtitle {
        font-size: 1.05rem;
        opacity: 0.9;
        margin: 0;
    }

    .breadcrumb-custom {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
        opacity: 0.9;
        margin-top: 1rem;
    }

    .breadcrumb-custom a {
        color: white;
        text-decoration: none;
        transition: opacity 0.3s;
    }

    .breadcrumb-custom a:hover {
        opacity: 0.8;
        text-decoration: underline;
    }

    .form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        position: relative;
        z-index: 2;
        overflow: hidden;
    }

    .form-header {
        background: linear-gradient(135deg, #2d3436 0%, #636e72 100%);
        color: white;
        padding: 1.5rem 2rem;
        border-bottom: none;
    }

    .form-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-body {
        padding: 2.5rem;
    }

    .form-section {
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .form-section:last-of-type {
        border-bottom: none;
        padding-bottom: 0;
    }

    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-icon {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
    }

    .form-label-custom {
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 0.7rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.95rem;
    }

    .label-required {
        color: #e74c3c;
        font-size: 1.1rem;
    }

    .form-control-custom, .form-select-custom {
        padding: 1rem 1.2rem;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #fafbfc;
        width: 100%;
    }

    .form-control-custom:focus, .form-select-custom:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .package-table-wrapper {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 1rem;
    }

    .package-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .package-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .package-table thead th {
        padding: 1rem 1.2rem;
        font-weight: 700;
        text-align: left;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .package-table tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .package-table tbody tr:hover {
        background: #f8f9fa;
    }

    .package-table tbody td {
        padding: 1rem 1.2rem;
        vertical-align: middle;
        border: none;
    }

    .btn-remove-row {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0.6rem;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-remove-row:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
    }

    .btn-add-row {
        background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.9rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .btn-add-row:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 184, 148, 0.3);
        color: white;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        padding-top: 2rem;
        border-top: 2px solid #f0f0f0;
        margin-top: 2rem;
    }

    .btn-back {
        background: white;
        color: #636e72;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-back:hover {
        border-color: #636e72;
        color: #2d3436;
        transform: translateY(-2px);
        text-decoration: none;
    }

    .btn-submit {
        background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 1rem 2.5rem;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 5px 15px rgba(0, 184, 148, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 184, 148, 0.4);
        color: white;
    }

    .alert-custom {
        border: none;
        border-radius: 15px;
        padding: 1.2rem 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        gap: 1rem;
        position: relative;
        z-index: 2;
        animation: slideDown 0.5s ease;
    }

    .alert-custom.error {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        color: white;
    }

    .alert-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .input-group-text-custom {
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        border: 2px solid #e9ecef;
        border-right: none;
        border-radius: 12px 0 0 12px;
        padding: 0 1rem;
        color: #636e72;
        font-weight: 600;
    }

    .form-control-with-icon {
        border-left: none;
        border-radius: 0 12px 12px 0;
    }

    @keyframes float {
        0%, 100% { 
            transform: translateY(0px) rotate(0deg); 
        }
        50% { 
            transform: translateY(-20px) rotate(5deg); 
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 1.8rem;
        }

        .form-body {
            padding: 1.5rem;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-back, .btn-submit {
            width: 100%;
            justify-content: center;
        }

        .package-table {
            font-size: 0.85rem;
        }
    }
</style>
@endsection

@section('content')
<div class="transaction-create-container">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-content">
                <div class="header-left">
                    <h1 class="page-title">
                        <div class="title-icon">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <span>Tambah Transaksi Baru</span>
                    </h1>
                    <p class="page-subtitle">Buat transaksi laundry untuk pelanggan</p>
                    <div class="breadcrumb-custom">
                        <a href="{{ route('transactions.index') }}">
                            <i class="fas fa-receipt"></i> Transaksi
                        </a>
                        <i class="fas fa-chevron-right"></i>
                        <span>Tambah Baru</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Error Alert -->
        @if(session('error'))
            <div class="alert-custom error">
                <div class="alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <strong>Error!</strong> {{ session('error') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-custom error">
                <div class="alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <strong>Terjadi kesalahan:</strong>
                    <ul style="margin: 0.5rem 0 0 0; padding-left: 1.5rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Form Card -->
        <div class="form-card">
            <div class="form-header">
                <h3 class="form-title">
                    <i class="fas fa-file-invoice"></i>
                    Form Transaksi
                </h3>
            </div>
            
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                
                <div class="form-body">
                    <!-- Customer Section -->
                    <div class="form-section">
                        <h4 class="section-title">
                            <div class="section-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            Informasi Pelanggan
                        </h4>
                        
                        <div class="mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-user-circle"></i>
                                Pilih Customer
                                <span class="label-required">*</span>
                            </label>
                            <select name="customer_id" class="form-select-custom" required>
                                <option value="">-- Pilih Customer --</option>
                                @foreach ($customers as $c)
                                    <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }} ({{ $c->phone }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Outlet Section -->
                    <div class="form-section">
                        <h4 class="section-title">
                            <div class="section-icon">
                                <i class="fas fa-store"></i>
                            </div>
                            Informasi Outlet
                        </h4>
                        
                        <div class="mb-4">
                            <label class="form-label-custom">
                                <i class="fas fa-building"></i>
                                Pilih Outlet
                                <span class="label-required">*</span>
                            </label>
                            <select name="outlet_id" class="form-select-custom" required>
                                <option value="">-- Pilih Outlet --</option>
                                @foreach ($outlets as $o)
                                    <option value="{{ $o->id }}" {{ old('outlet_id') == $o->id ? 'selected' : '' }}>
                                        {{ $o->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Package Section -->
                    <div class="form-section">
                        <h4 class="section-title">
                            <div class="section-icon">
                                <i class="fas fa-box"></i>
                            </div>
                            Layanan & Paket
                        </h4>

                        <div class="package-table-wrapper">
                            <table class="package-table" id="package-table">
                                <thead>
                                    <tr>
                                        <th style="width: 60%">Paket Layanan</th>
                                        <th style="width: 25%">Quantity</th>
                                        <th style="width: 15%; text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name="package_id[]" class="form-select-custom" required>
                                                <option value="">-- Pilih Paket --</option>
                                                @foreach ($packages as $p)
                                                    <option value="{{ $p->id }}">
                                                        {{ $p->name }} - Rp {{ number_format($p->price, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input 
                                                type="number" 
                                                name="qty[]" 
                                                class="form-control-custom" 
                                                min="1" 
                                                value="1" 
                                                required
                                                placeholder="Jumlah"
                                            >
                                        </td>
                                        <td style="text-align: center;">
                                            <button type="button" class="btn-remove-row remove-row" title="Hapus baris">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <button type="button" id="add-row" class="btn-add-row">
                                <i class="fa fa-plus"></i> Tambah Paket Lainnya
                            </button>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="{{ route('transactions.index') }}" class="btn-back">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="fa fa-save"></i>
                            Simpan Transaksi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add new row functionality
    document.getElementById('add-row').addEventListener('click', function() {
        let table = document.querySelector('#package-table tbody');
        let firstRow = table.rows[0];
        let newRow = firstRow.cloneNode(true);
        
        // Clear all inputs and selects in the new row
        newRow.querySelectorAll('input, select').forEach(el => {
            if (el.type === 'number') {
                el.value = '1';
            } else {
                el.value = '';
            }
        });
        
        table.appendChild(newRow);
    });

    // Remove row functionality with event delegation
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            let allRows = document.querySelectorAll('#package-table tbody tr');
            if (allRows.length > 1) {
                e.target.closest('tr').remove();
            } else {
                alert('Minimal harus ada 1 paket!');
            }
        }
    });

    // Auto-hide error alerts after 8 seconds
    const alerts = document.querySelectorAll('.alert-custom');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.animation = 'slideDown 0.5s ease reverse';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 8000);
    });

    // Form validation before submit
    document.querySelector('form').addEventListener('submit', function(e) {
        let customerSelect = document.querySelector('select[name="customer_id"]');
        let outletSelect = document.querySelector('select[name="outlet_id"]');
        let packageSelects = document.querySelectorAll('select[name="package_id[]"]');
        
        if (!customerSelect.value) {
            e.preventDefault();
            alert('Silakan pilih customer terlebih dahulu!');
            customerSelect.focus();
            return false;
        }
        
        if (!outletSelect.value) {
            e.preventDefault();
            alert('Silakan pilih outlet terlebih dahulu!');
            outletSelect.focus();
            return false;
        }
        
        let hasEmptyPackage = false;
        packageSelects.forEach(select => {
            if (!select.value) {
                hasEmptyPackage = true;
            }
        });
        
        if (hasEmptyPackage) {
            e.preventDefault();
            alert('Semua paket harus dipilih! Hapus baris kosong atau pilih paket.');
            return false;
        }
    });
});
</script>
@endsection