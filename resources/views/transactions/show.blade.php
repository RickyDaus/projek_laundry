@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('styles')
<style>
    .transaction-detail-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .transaction-detail-container::before {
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

    .transaction-detail-container::after {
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

    .transaction-id {
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem 1.5rem;
        border-radius: 50px;
        font-size: 1.2rem;
        font-weight: 700;
        display: inline-block;
        margin-top: 0.5rem;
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
        margin-bottom: 2rem;
    }

    .info-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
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
        flex-direction: column;
        gap: 0.5rem;
        padding: 1rem 0;
        border-bottom: 1px dashed #e9ecef;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: #636e72;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-value {
        font-weight: 700;
        color: #2d3436;
        font-size: 1rem;
    }

    .customer-avatar-large {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 2rem;
        margin: 0 auto 1rem;
    }

    .status-badges {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        margin-top: 0.5rem;
    }

    .status-badge {
        padding: 0.7rem 1.5rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .status-badge.received {
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
        color: white;
    }

    .status-badge.processing {
        background: linear-gradient(135deg, #fdcb6e 0%, #f39c12 100%);
        color: white;
    }

    .status-badge.done {
        background: linear-gradient(135deg, #55efc4 0%, #00b894 100%);
        color: white;
    }

    .payment-badge {
        padding: 0.7rem 1.5rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .payment-badge.paid {
        background: #d4edda;
        color: #155724;
    }

    .payment-badge.unpaid {
        background: #f8d7da;
        color: #721c24;
    }

    .items-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        position: relative;
        z-index: 2;
        overflow: hidden;
        grid-column: 1 / -1;
    }

    .items-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .items-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .items-count {
        background: rgba(255, 255, 255, 0.2);
        padding: 0.3rem 1rem;
        border-radius: 50px;
        font-size: 0.9rem;
    }

    .items-body {
        padding: 2rem;
    }

    .items-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 1.5rem;
    }

    .items-table thead {
        background: linear-gradient(135deg, #2d3436 0%, #636e72 100%);
        color: white;
    }

    .items-table thead th {
        padding: 1rem 1.5rem;
        font-weight: 700;
        text-align: left;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .items-table thead th:first-child {
        border-radius: 10px 0 0 0;
    }

    .items-table thead th:last-child {
        border-radius: 0 10px 0 0;
    }

    .items-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #e9ecef;
    }

    .items-table tbody tr:hover {
        background: #f8f9fa;
    }

    .items-table tbody td {
        padding: 1.2rem 1.5rem;
        vertical-align: middle;
        color: #2d3436;
        border: none;
    }

    .package-name {
        font-weight: 700;
        color: #2d3436;
        font-size: 1rem;
    }

    .qty-badge {
        background: #667eea;
        color: white;
        padding: 0.4rem 1rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9rem;
        display: inline-block;
    }

    .price-text {
        font-weight: 600;
        color: #636e72;
    }

    .subtotal-text {
        font-weight: 700;
        color: #667eea;
        font-size: 1.05rem;
    }

    .total-row {
        background: linear-gradient(135deg, #2d3436 0%, #636e72 100%);
        color: white;
    }

    .total-row td {
        padding: 1.5rem 1.5rem !important;
        font-weight: 700;
        font-size: 1.1rem;
        border: none !important;
    }

    .total-row td:last-child {
        border-radius: 0 0 10px 0;
    }

    .total-row td:first-child {
        border-radius: 0 0 0 10px;
    }

    .total-amount {
        font-size: 1.5rem;
        color: #00b894;
        font-weight: 700;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
    }

    .btn-print {
        background: linear-gradient(135deg, #2d3436 0%, #636e72 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 1rem 2rem;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 5px 15px rgba(45, 52, 54, 0.3);
    }

    .btn-print:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(45, 52, 54, 0.4);
        color: white;
        text-decoration: none;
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

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid #f0f0f0;
    }

    .summary-item {
        text-align: center;
        padding: 1.5rem;
        background: #f8f9fa;
        border-radius: 12px;
    }

    .summary-label {
        font-size: 0.85rem;
        color: #636e72;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
    }

    .summary-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2d3436;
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

        .summary-grid {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column-reverse;
        }

        .btn-print, .btn-back {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="transaction-detail-container">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-content">
                <h1 class="page-title">
                    <div class="title-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <span>Detail Transaksi</span>
                </h1>
                <div class="transaction-id">
                    <i class="fas fa-hashtag"></i>
                    {{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}
                </div>
                <div class="breadcrumb-custom">
                    <a href="{{ route('transactions.index') }}">
                        <i class="fas fa-receipt"></i> Transaksi
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span>Detail #{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        </div>

        <div class="content-grid">
            <!-- Customer Info Card -->
            <div class="info-card">
                <div class="info-header">
                    <div class="info-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3 class="info-title">Informasi Customer</h3>
                </div>
                
                <div class="customer-avatar-large">
                    {{ strtoupper(substr($transaction->customer->name ?? 'U', 0, 1)) }}
                </div>
                
                <div class="info-row">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-value">{{ $transaction->customer->name ?? '-' }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Nomor Telepon</span>
                    <span class="info-value">
                        <i class="fas fa-phone" style="color: #667eea;"></i>
                        {{ $transaction->customer->phone ?? '-' }}
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Alamat</span>
                    <span class="info-value">
                        <i class="fas fa-map-marker-alt" style="color: #667eea;"></i>
                        {{ $transaction->customer->address ?? '-' }}
                    </span>
                </div>

                @if($transaction->customer->email)
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">
                        <i class="fas fa-envelope" style="color: #667eea;"></i>
                        {{ $transaction->customer->email }}
                    </span>
                </div>
                @endif
            </div>

            <!-- Transaction Info Card -->
            <div class="info-card">
                <div class="info-header">
                    <div class="info-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h3 class="info-title">Informasi Transaksi</h3>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Outlet</span>
                    <span class="info-value">
                        <i class="fas fa-store" style="color: #667eea;"></i>
                        {{ $transaction->outlet->name ?? '-' }}
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Tanggal Transaksi</span>
                    <span class="info-value">
                        <i class="fas fa-calendar" style="color: #667eea;"></i>
                        {{ $transaction->created_at->format('d F Y, H:i') }} WIB
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Status Pesanan</span>
                    <div class="status-badges">
                        <span class="status-badge {{ $transaction->status }}">
                            @if($transaction->status == 'received')
                                <i class="fas fa-inbox"></i> Received
                            @elseif($transaction->status == 'processing')
                                <i class="fas fa-sync"></i> Processing
                            @elseif($transaction->status == 'done')
                                <i class="fas fa-check-circle"></i> Done
                            @else
                                {{ ucfirst($transaction->status) }}
                            @endif
                        </span>
                    </div>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Status Pembayaran</span>
                    <div class="status-badges">
                        <span class="payment-badge {{ $transaction->status_payment == 'lunas' ? 'paid' : 'unpaid' }}">
                            @if($transaction->status_payment == 'lunas')
                                <i class="fas fa-check-circle"></i> LUNAS
                            @else
                                <i class="fas fa-times-circle"></i> BELUM BAYAR
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Card -->
        <div class="items-card">
            <div class="items-header">
                <h3 class="items-title">
                    <i class="fas fa-box"></i>
                    Daftar Paket Layanan
                </h3>
                <span class="items-count">{{ $transaction->items->count() }} Paket</span>
            </div>
            
            <div class="items-body">
                <table class="items-table">
                    <thead>
                        <tr>
                            <th style="width: 50%">Nama Paket</th>
                            <th style="width: 15%; text-align: center;">Quantity</th>
                            <th style="width: 17.5%; text-align: right;">Harga Satuan</th>
                            <th style="width: 17.5%; text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->items as $item)
                        <tr>
                            <td>
                                <div class="package-name">
                                    <i class="fas fa-cube" style="color: #667eea; margin-right: 0.5rem;"></i>
                                    {{ $item->package->name ?? '-' }}
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <span class="qty-badge">{{ $item->qty }}x</span>
                            </td>
                            <td style="text-align: right;">
                                <span class="price-text">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                            </td>
                            <td style="text-align: right;">
                                <span class="subtotal-text">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </td>
                        </tr>
                        @endforeach
                        <tr class="total-row">
                            <td colspan="3" style="text-align: right;">
                                <i class="fas fa-calculator"></i> TOTAL PEMBAYARAN
                            </td>
                            <td style="text-align: right;">
                                <span class="total-amount">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Summary -->
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">Total Item</div>
                        <div class="summary-value">{{ $transaction->items->count() }}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Total Quantity</div>
                        <div class="summary-value">{{ $transaction->items->sum('qty') }}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Total Bayar</div>
                        <div class="summary-value" style="color: #00b894;">
                            Rp {{ number_format($transaction->total, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="{{ route('transactions.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                    <a href="{{ route('transactions.print', $transaction->id) }}" target="_blank" class="btn-print">
                        <i class="fas fa-print"></i>
                        Cetak Struk
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection