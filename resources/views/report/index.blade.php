@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('styles')
    <style>
        .report-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: calc(100vh - 200px);
            padding: 2rem 0;
            border-radius: 20px;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .report-container::before {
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

        .report-container::after {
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

        .page-subtitle {
            font-size: 1.05rem;
            opacity: 0.9;
            margin: 0;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
            position: relative;
            z-index: 2;
        }

        .summary-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .summary-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-info h3 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2d3436;
            margin-bottom: 0.3rem;
        }

        .summary-info p {
            color: #636e72;
            margin: 0;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .summary-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .summary-icon.revenue {
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            color: white;
        }

        .summary-icon.transactions {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .filter-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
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

        .form-control-custom {
            padding: 0.9rem 1.2rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #fafbfc;
            width: 100%;
        }

        .form-control-custom:focus {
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

        .transactions-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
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

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(5deg);
            }
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 1.8rem;
            }

            .summary-cards {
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
        }
    </style>
@endsection

@section('content')
    <div class="report-container">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <div class="header-content">
                    <h1 class="page-title">
                        <div class="title-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <span>Laporan Transaksi</span>
                    </h1>
                    <p class="page-subtitle">Analisis dan laporan transaksi laundry berdasarkan periode</p>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="summary-cards">
                <div class="summary-card">
                    <div class="summary-content">
                        <div class="summary-info">
                            <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                            <p>Total Pendapatan</p>
                        </div>
                        <div class="summary-icon revenue">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-content">
                        <div class="summary-info">
                            <h3>{{ $totalOrders }}</h3>
                            <p>Total Transaksi</p>
                        </div>
                        <div class="summary-icon transactions">
                            <i class="fas fa-receipt"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Card -->
            <div class="filter-card">
                <h3 class="filter-title">
                    <i class="fas fa-filter"></i>
                    Filter Periode
                </h3>
                <form method="GET" action="{{ url('report') }}" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $start }}" class="form-control-custom">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $end }}" class="form-control-custom">
                    </div>
                    <div class="col-md-4 align-self-end">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-search"></i> Filter Laporan
                        </button>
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
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ url('report/pdf?start_date=' . $start . '&end_date=' . $end) }}" target="_blank"
                            class="btn btn-light text-primary fw-bold">
                            <i class="fas fa-file-pdf"></i> Cetak PDF
                        </a>
                        <span class="transactions-count">Total: {{ $transactions->count() }} transaksi</span>
                    </div>
                    <h3 class="transactions-title">
                        <i class="fas fa-list"></i>
                        Data Transaksi
                    </h3>
                    <span class="transactions-count">Total: {{ $transactions->count() }} transaksi</span>
                </div>

                @if ($transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="transaction-table">
                            <thead>
                                <tr>
                                    <th style="width:5%">#</th>
                                    <th>Customer</th>
                                    <th>Outlet</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Tanggal</th>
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
                                                    <div class="customer-id">ID:
                                                        #{{ str_pad($trx->id, 4, '0', STR_PAD_LEFT) }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="outlet-badge">
                                                <i class="fas fa-store"></i>
                                                {{ $trx->outlet->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="total-amount">Rp {{ number_format($trx->total, 0, ',', '.') }}
                                            </div>
                                            <span
                                                class="payment-badge {{ $trx->status_payment == 'lunas' ? 'paid' : 'unpaid' }}">
                                                {{ $trx->status_payment == 'lunas' ? 'LUNAS' : 'BELUM BAYAR' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="status-badge {{ $trx->status }}">
                                                @if ($trx->status == 'received')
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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="empty-title">Tidak Ada Data</h3>
                        <p class="empty-text">Tidak ada transaksi dalam rentang tanggal yang dipilih.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
