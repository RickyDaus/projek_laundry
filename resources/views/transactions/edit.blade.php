@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('styles')
<style>
    .transaction-edit-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .transaction-edit-container::before {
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

    .transaction-edit-container::after {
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
        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        color: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 20px 40px rgba(243, 156, 18, 0.3);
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

    .content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        position: relative;
        z-index: 2;
    }

    .info-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .info-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .info-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    .info-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2d3436;
        margin: 0;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.8rem 0;
        border-bottom: 1px dashed #e9ecef;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: #636e72;
        font-size: 0.95rem;
    }

    .info-value {
        font-weight: 700;
        color: #2d3436;
        font-size: 0.95rem;
    }

    .customer-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .outlet-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .total-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
        color: white;
        padding: 0.6rem 1.2rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .items-table {
        width: 100%;
        margin-top: 1rem;
    }

    .items-table th {
        background: #f8f9fa;
        padding: 0.8rem;
        font-weight: 700;
        color: #2d3436;
        font-size: 0.85rem;
        text-transform: uppercase;
    }

    .items-table td {
        padding: 0.8rem;
        border-bottom: 1px solid #e9ecef;
        color: #636e72;
    }

    .form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        position: relative;
        z-index: 2;
        overflow: hidden;
        grid-column: 1 / -1;
    }

    .form-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .form-group {
        position: relative;
    }

    .form-label-custom {
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 0.7rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
    }

    .label-required {
        color: #e74c3c;
        font-size: 1.1rem;
    }

    .form-select-custom {
        padding: 1rem 1.2rem;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #fafbfc;
        width: 100%;
        font-weight: 600;
    }

    .form-select-custom:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .status-preview {
        display: flex;
        gap: 1rem;
        margin-top: 0.5rem;
        flex-wrap: wrap;
    }

    .status-option {
        padding: 0.6rem 1.2rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-option.received {
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
        color: white;
    }

    .status-option.processing {
        background: linear-gradient(135deg, #fdcb6e 0%, #f39c12 100%);
        color: white;
    }

    .status-option.done {
        background: linear-gradient(135deg, #55efc4 0%, #00b894 100%);
        color: white;
    }

    .payment-preview {
        display: flex;
        gap: 1rem;
        margin-top: 0.5rem;
    }

    .payment-option {
        padding: 0.6rem 1.2rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .payment-option.paid {
        background: #d4edda;
        color: #155724;
    }

    .payment-option.unpaid {
        background: #f8d7da;
        color: #721c24;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        padding-top: 2rem;
        border-top: 2px solid #f0f0f0;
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

    @keyframes float {
        0%, 100% { 
            transform: translateY(0px) rotate(0deg); 
        }
        50% { 
            transform: translateY(-20px) rotate(5deg); 
        }
    }

    @media (max-width: 992px) {
        .content-grid {
            grid-template-columns: 1fr;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-back, .btn-submit {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="transaction-edit-container">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-content">
                <h1 class="page-title">
                    <div class="title-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <span>Edit Status Transaksi</span>
                </h1>
                <p class="page-subtitle">Update status dan pembayaran transaksi</p>
                <div class="breadcrumb-custom">
                    <a href="{{ route('transactions.index') }}">
                        <i class="fas fa-receipt"></i> Transaksi
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span>Edit #{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        </div>

        <div class="content-grid">
            <!-- Transaction Info Card -->
            <div class="info-card">
                <div class="info-header">
                    <div class="info-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <h3 class="info-title">Informasi Transaksi</h3>
                </div>
                
                <div class="info-row">
                    <span class="info-label">ID Transaksi</span>
                    <span class="info-value">#{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Customer</span>
                    <span class="customer-badge">
                        <i class="fas fa-user"></i>
                        {{ $transaction->customer->name ?? '-' }}
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Outlet</span>
                    <span class="outlet-badge">
                        <i class="fas fa-store"></i>
                        {{ $transaction->outlet->name ?? '-' }}
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Tanggal Transaksi</span>
                    <span class="info-value">{{ $transaction->created_at->format('d M Y, H:i') }} WIB</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Total Pembayaran</span>
                    <span class="total-badge">
                        <i class="fas fa-money-bill-wave"></i>
                        Rp {{ number_format($transaction->total, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Items Card -->
            <div class="info-card">
                <div class="info-header">
                    <div class="info-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3 class="info-title">Daftar Paket Layanan</h3>
                </div>
                
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Paket</th>
                            <th style="text-align: center;">Qty</th>
                            <th style="text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction->items as $item)
                        <tr>
                            <td style="font-weight: 600; color: #2d3436;">{{ $item->package->name ?? '-' }}</td>
                            <td style="text-align: center; font-weight: 700;">{{ $item->qty }}x</td>
                            <td style="text-align: right; font-weight: 700; color: #667eea;">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Edit Form Card -->
        <div class="form-card">
            <div class="form-header">
                <h3 class="form-title">
                    <i class="fas fa-sliders-h"></i>
                    Ubah Status Transaksi
                </h3>
            </div>
            
            <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-body">
                    <div class="form-grid">
                        <!-- Status Transaksi -->
                        <div class="form-group">
                            <label class="form-label-custom">
                                <i class="fas fa-tasks"></i>
                                Status Transaksi
                                <span class="label-required">*</span>
                            </label>
                            <select name="status" class="form-select-custom" id="statusSelect" required>
                                <option value="received" {{ $transaction->status == 'received' ? 'selected' : '' }}>
                                    Received - Pesanan Diterima
                                </option>
                                <option value="processing" {{ $transaction->status == 'processing' ? 'selected' : '' }}>
                                    Processing - Sedang Diproses
                                </option>
                                <option value="done" {{ $transaction->status == 'done' ? 'selected' : '' }}>
                                    Done - Selesai
                                </option>
                            </select>
                            <div class="status-preview">
                                <span class="status-option received">Received</span>
                                <span class="status-option processing">Processing</span>
                                <span class="status-option done">Done</span>
                            </div>
                        </div>

                        <!-- Status Pembayaran -->
                        <div class="form-group">
                            <label class="form-label-custom">
                                <i class="fas fa-credit-card"></i>
                                Status Pembayaran
                                <span class="label-required">*</span>
                            </label>
                            <select name="status_payment" class="form-select-custom" id="paymentSelect" required>
                                <option value="belum_dibayar" {{ $transaction->status_payment == 'belum_dibayar' ? 'selected' : '' }}>
                                    Belum Lunas
                                </option>
                                <option value="lunas" {{ $transaction->status_payment == 'lunas' ? 'selected' : '' }}>
                                    Lunas
                                </option>
                            </select>
                            <div class="payment-preview">
                                <span class="payment-option unpaid">
                                    <i class="fas fa-times-circle"></i> BELUM BAYAR
                                </span>
                                <span class="payment-option paid">
                                    <i class="fas fa-check-circle"></i> LUNAS
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('transactions.index') }}" class="btn-back">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection