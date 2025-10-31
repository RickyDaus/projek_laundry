@extends('layouts.app')

@section('title', 'Daftar Transaksi')

@section('styles')
<style>
    .transactions-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .transactions-container::before {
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

    .transactions-container::after {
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

    .btn-add-transaction {
        background: white;
        color: #667eea;
        border: none;
        border-radius: 50px;
        padding: 1rem 2rem;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .btn-add-transaction:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
        color: #667eea;
        text-decoration: none;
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

    .alert-custom.success {
        background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
        color: white;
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

    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
        position: relative;
        z-index: 2;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .stat-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-info h3 {
        font-size: 2rem;
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 0.3rem;
    }

    .stat-info p {
        color: #636e72;
        margin: 0;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .stat-icon.received {
        background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
        color: white;
    }

    .stat-icon.processing {
        background: linear-gradient(135deg, #fdcb6e 0%, #f39c12 100%);
        color: white;
    }

    .stat-icon.done {
        background: linear-gradient(135deg, #55efc4 0%, #00b894 100%);
        color: white;
    }

    .stat-icon.total {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .filter-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        position: relative;
        z-index: 2;
        margin-bottom: 2rem;
    }

    .filter-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-control-custom, .form-select-custom {
        padding: 0.9rem 1.2rem;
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

    .btn-filter {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.9rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .btn-reset {
        background: white;
        color: #636e72;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 0.9rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-reset:hover {
        border-color: #636e72;
        color: #2d3436;
        transform: translateY(-2px);
        text-decoration: none;
    }

    .transactions-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        position: relative;
        z-index: 2;
        overflow: hidden;
    }

    .transactions-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .transactions-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .transactions-count {
        background: rgba(255, 255, 255, 0.2);
        padding: 0.3rem 1rem;
        border-radius: 50px;
        font-size: 0.9rem;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .transaction-table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .transaction-table thead {
        background: linear-gradient(135deg, #2d3436 0%, #636e72 100%);
        color: white;
    }

    .transaction-table thead th {
        padding: 1.2rem 1.5rem;
        font-weight: 700;
        text-align: left;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .transaction-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #e9ecef;
    }

    .transaction-table tbody tr:hover {
        background: #f8f9fa;
        transform: scale(1.001);
    }

    .transaction-table tbody td {
        padding: 1.5rem 1.5rem;
        vertical-align: top;
        color: #2d3436;
        border: none;
    }

    .customer-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .customer-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .customer-details {
        flex: 1;
    }

    .customer-name {
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 0.2rem;
        font-size: 1rem;
    }

    .customer-id {
        font-size: 0.85rem;
        color: #636e72;
    }

    .outlet-badge {
        background: linear-gradient(135deg, #f0f0f0 0%, #e0e0e0 100%);
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        color: #2d3436;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.9rem;
    }

    .items-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .items-list li {
        padding: 0.5rem 0;
        border-bottom: 1px dashed #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }

    .items-list li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .item-name {
        font-weight: 600;
        color: #2d3436;
        font-size: 0.9rem;
    }

    .item-qty {
        background: #667eea;
        color: white;
        padding: 0.2rem 0.6rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-left: 0.5rem;
    }

    .item-price {
        color: #667eea;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .total-amount {
        font-size: 1.3rem;
        font-weight: 700;
        color: #00b894;
    }

    .payment-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-top: 0.3rem;
    }

    .payment-badge.paid {
        background: #d4edda;
        color: #155724;
    }

    .payment-badge.unpaid {
        background: #f8d7da;
        color: #721c24;
    }

    .status-badge {
        padding: 0.6rem 1.2rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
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

    .date-display {
        font-size: 0.9rem;
        color: #636e72;
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .date-day {
        font-weight: 700;
        color: #2d3436;
        font-size: 1rem;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .btn-detail {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .btn-detail:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-edit {
        background: linear-gradient(135deg, #f9ca24 0%, #f39c12 100%);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(249, 202, 36, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        width: 120px;
        height: 120px;
        margin: 0 auto 2rem;
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: #adb5bd;
    }

    .empty-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 0.5rem;
    }

    .empty-text {
        color: #636e72;
        margin-bottom: 2rem;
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

        .stats-row {
            grid-template-columns: 1fr;
        }

        .transaction-table {
            font-size: 0.85rem;
        }

        .transaction-table thead th,
        .transaction-table tbody td {
            padding: 1rem;
        }

        .customer-info {
            flex-direction: column;
            align-items: flex-start;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-detail, .btn-edit, .btn-delete {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="transactions-container">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-content">
                <div class="header-left">
                    <h1 class="page-title">
                        <div class="title-icon">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <span>Daftar Transaksi</span>
                    </h1>
                    <p class="page-subtitle">Kelola semua transaksi pelanggan laundry Anda</p>
                </div>
                <div>
                    <a href="{{ route('transactions.create') }}" class="btn-add-transaction">
                        <i class="fas fa-plus"></i>
                        Tambah Transaksi
                    </a>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        @if (session('success'))
            <div class="alert-custom success">
                <div class="alert-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert-custom error">
                <div class="alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <strong>Error!</strong> {{ session('error') }}
                </div>
            </div>
        @endif

        <!-- Statistics Row - Hanya 4 Card -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-info">
                        <h3>{{ $transactions->count() }}</h3>
                        <p>Total Transaksi</p>
                    </div>
                    <div class="stat-icon total">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-info">
                        <h3>{{ $transactions->where('status', 'received')->count() }}</h3>
                        <p>Received</p>
                    </div>
                    <div class="stat-icon received">
                        <i class="fas fa-inbox"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-info">
                        <h3>{{ $transactions->where('status', 'processing')->count() }}</h3>
                        <p>Processing</p>
                    </div>
                    <div class="stat-icon processing">
                        <i class="fas fa-sync"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-info">
                        <h3>{{ $transactions->where('status', 'done')->count() }}</h3>
                        <p>Done</p>
                    </div>
                    <div class="stat-icon done">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="filter-card">
            <h3 class="filter-title">
                <i class="fas fa-filter"></i>
                Filter & Pencarian
            </h3>
            <form method="GET" class="row g-3">
                <div class="col-md-5">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control-custom" 
                        value="{{ request('search') }}" 
                        placeholder="Cari nama customer atau ID transaksi..."
                    >
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select-custom">
                        <option value="">Semua Status</option>
                        <option value="received" {{ request('status')=='received' ? 'selected' : '' }}>Received</option>
                        <option value="processing" {{ request('status')=='processing' ? 'selected' : '' }}>Processing</option>
                        <option value="done" {{ request('status')=='done' ? 'selected' : '' }}>Done</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('transactions.index') }}" class="btn-reset">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Transactions Table -->
        <div class="transactions-card">
            <div class="transactions-header">
                <h3 class="transactions-title">
                    <i class="fas fa-list"></i>
                    Data Transaksi
                </h3>
                <span class="transactions-count">Total: {{ $transactions->count() }} transaksi</span>
            </div>

            @if($transactions->count() > 0)
                <div class="table-responsive">
                    <table class="transaction-table">
                        <thead>
                            <tr>
                                <th style="width:5%">#</th>
                                <th>Customer</th>
                                <th>Outlet</th>
                                <th>Item Layanan</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Tanggal</th>
                                <th class="text-center" style="width: 200px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $trx)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="customer-info">
                                            <div class="customer-avatar">
                                                {{ strtoupper(substr($trx->customer->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <div class="customer-details">
                                                <div class="customer-name">{{ $trx->customer->name ?? '-' }}</div>
                                                <div class="customer-id">ID: #{{ str_pad($trx->id, 4, '0', STR_PAD_LEFT) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="outlet-badge">
                                            <i class="fas fa-store"></i>
                                            {{ $trx->outlet->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <ul class="items-list">
                                            @foreach ($trx->items as $item)
                                                <li>
                                                    <div>
                                                        <span class="item-name">{{ $item->package->name ?? '-' }}</span>
                                                        <span class="item-qty">{{ $item->qty }}x</span>
                                                    </div>
                                                    <span class="item-price">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="text-end">
                                        <div class="total-amount">Rp {{ number_format($trx->total, 0, ',', '.') }}</div>
                                        <span class="payment-badge {{ $trx->status_payment == 'lunas' ? 'paid' : 'unpaid' }}">
                                            {{ $trx->status_payment == 'lunas' ? 'LUNAS' : 'BELUM BAYAR' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="status-badge {{ $trx->status }}">
                                            @if($trx->status == 'received')
                                                Received
                                            @elseif($trx->status == 'processing')
                                                Processing
                                            @elseif($trx->status == 'done')
                                                Done
                                            @else
                                                {{ ucfirst($trx->status) }}
                                            @endif
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="date-display">
                                            <span class="date-day">{{ $trx->created_at->format('d M Y') }}</span>
                                            <span>{{ $trx->created_at->format('H:i') }} WIB</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="action-buttons">
                                            <a href="{{ route('transactions.show', $trx->id) }}" class="btn-detail" title="Lihat Detail">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                            <a href="{{ route('transactions.edit', $trx->id) }}" class="btn-edit" title="Edit Status">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                @csrf 
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete" title="Hapus Transaksi">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <h3 class="empty-title">Belum Ada Transaksi</h3>
                    <p class="empty-text">Belum ada transaksi yang tercatat. Mulai tambahkan transaksi baru.</p>
                    <a href="{{ route('transactions.create') }}" class="btn-add-transaction">
                        <i class="fas fa-plus"></i>
                        Tambah Transaksi Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-custom');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.animation = 'slideDown 0.5s ease reverse';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });
});
</script>
@endsection