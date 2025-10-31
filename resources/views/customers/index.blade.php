@extends('layouts.app')

@section('styles')
<style>
    .customers-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .customers-container::before {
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

    .customers-container::after {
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

    .header-actions {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .btn-add-customer {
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

    .btn-add-customer:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
        color: #667eea;
        text-decoration: none;
    }

    .stats-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        position: relative;
        z-index: 2;
        margin-bottom: 2rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }

    .stat-item {
        text-align: center;
        padding: 1rem;
        border-radius: 10px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #667eea;
        display: block;
        margin-bottom: 0.3rem;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #636e72;
        font-weight: 600;
    }

    .alert-custom {
        background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
        color: white;
        border: none;
        border-radius: 15px;
        padding: 1.2rem 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 20px rgba(0, 184, 148, 0.3);
        display: flex;
        align-items: center;
        gap: 1rem;
        position: relative;
        z-index: 2;
        animation: slideDown 0.5s ease;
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

    .search-filter-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        position: relative;
        z-index: 2;
        margin-bottom: 2rem;
    }

    .search-box {
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid #e9ecef;
        border-radius: 50px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 1.2rem;
        top: 50%;
        transform: translateY(-50%);
        color: #636e72;
        font-size: 1rem;
    }

    .table-card {
        background: white;
        border-radius: 20px;
        padding: 0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        position: relative;
        z-index: 2;
        overflow: hidden;
    }

    .table-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 1.5rem 2rem;
        border-bottom: 2px solid #e9ecef;
    }

    .table-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2d3436;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .custom-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .custom-table thead th {
        padding: 1.2rem 1.5rem;
        font-weight: 700;
        text-align: left;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .custom-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #e9ecef;
    }

    .custom-table tbody tr:hover {
        background: #f8f9fa;
        transform: scale(1.01);
    }

    .custom-table tbody td {
        padding: 1.2rem 1.5rem;
        vertical-align: middle;
        color: #2d3436;
        border: none;
    }

    .customer-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .customer-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .customer-details {
        flex: 1;
    }

    .customer-name {
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 0.2rem;
    }

    .customer-id {
        font-size: 0.85rem;
        color: #636e72;
    }

    .contact-info {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        color: #636e72;
    }

    .contact-icon {
        color: #667eea;
        width: 16px;
    }

    .address-text {
        max-width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #636e72;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .btn-action {
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .btn-edit {
        background: linear-gradient(135deg, #f9ca24 0%, #f39c12 100%);
        color: white;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(249, 202, 36, 0.4);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        color: white;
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
        .header-content {
            flex-direction: column;
            align-items: flex-start;
        }

        .page-title {
            font-size: 1.8rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .custom-table {
            font-size: 0.9rem;
        }

        .custom-table thead th,
        .custom-table tbody td {
            padding: 1rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-action {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="customers-container">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-content">
                <div class="header-left">
                    <h1 class="page-title">
                        <div class="title-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <span>Kelola Pelanggan</span>
                    </h1>
                    <p class="page-subtitle">Manajemen database pelanggan laundry Anda</p>
                </div>
                <div class="header-actions">
                    <a href="{{ route('customers.create') }}" class="btn-add-customer">
                        <i class="fas fa-user-plus"></i>
                        Tambah Pelanggan
                    </a>
                </div>
            </div>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
            <div class="alert-custom">
                <div class="alert-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Stats Card -->
        <div class="stats-card">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-value">{{ $customers->count() }}</span>
                    <span class="stat-label">Total Pelanggan</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value">{{ $customers->where('created_at', '>=', now()->subDays(30))->count() }}</span>
                    <span class="stat-label">Pelanggan Baru (30 Hari)</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value">{{ $customers->whereNotNull('email')->count() }}</span>
                    <span class="stat-label">Dengan Email</span>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="search-filter-card">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input 
                    type="text" 
                    class="search-input" 
                    id="searchInput"
                    placeholder="Cari berdasarkan nama, telepon, atau alamat..."
                >
            </div>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-header">
                <h3 class="table-title">
                    <i class="fas fa-list"></i>
                    Daftar Pelanggan
                </h3>
            </div>
            
            @if($customers->count() > 0)
                <div class="table-responsive">
                    <table class="custom-table" id="customersTable">
                        <thead>
                            <tr>
                                <th>Pelanggan</th>
                                <th>Kontak</th>
                                <th>Alamat</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customers as $c)
                                <tr>
                                    <td>
                                        <div class="customer-info">
                                            <div class="customer-avatar">
                                                {{ strtoupper(substr($c->name, 0, 1)) }}
                                            </div>
                                            <div class="customer-details">
                                                <div class="customer-name">{{ $c->name }}</div>
                                                <div class="customer-id">ID: #{{ str_pad($c->id, 4, '0', STR_PAD_LEFT) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <div class="contact-item">
                                                <i class="fas fa-phone contact-icon"></i>
                                                <span>{{ $c->phone }}</span>
                                            </div>
                                            @if($c->email)
                                                <div class="contact-item">
                                                    <i class="fas fa-envelope contact-icon"></i>
                                                    <span>{{ $c->email }}</span>
                                                </div>
                                            @else
                                                <div class="contact-item">
                                                    <i class="fas fa-envelope contact-icon"></i>
                                                    <span style="color: #adb5bd;">Tidak ada email</span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="address-text" title="{{ $c->address }}">
                                            <i class="fas fa-map-marker-alt" style="color: #667eea; margin-right: 0.5rem;"></i>
                                            {{ $c->address }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-buttons" style="justify-content: center;">
                                            <a href="{{ route('customers.edit', $c->id) }}" class="btn-action btn-edit">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>
                                            <form action="{{ route('customers.destroy', $c->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus pelanggan {{ $c->name }}?')">
                                                @csrf 
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete">
                                                    <i class="fas fa-trash"></i>
                                                    Hapus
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
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="empty-title">Belum Ada Pelanggan</h3>
                    <p class="empty-text">Mulai tambahkan pelanggan untuk mengelola transaksi laundry Anda</p>
                    <a href="{{ route('customers.create') }}" class="btn-add-customer">
                        <i class="fas fa-user-plus"></i>
                        Tambah Pelanggan Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('customersTable');
    
    if (searchInput && table) {
        const tbody = table.querySelector('tbody');
        const rows = tbody.querySelectorAll('tr');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            // Show empty state if no results
            const visibleRows = tbody.querySelectorAll('tr[style=""]').length;
            if (visibleRows === 0 && searchTerm !== '') {
                // Could add a "no results" message here
            }
        });
    }

    // Auto-hide success alert after 5 seconds
    const alert = document.querySelector('.alert-custom');
    if (alert) {
        setTimeout(() => {
            alert.style.animation = 'slideDown 0.5s ease reverse';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    }
});
</script>
@endsection