@extends('layouts.app')

@section('styles')
<style>
    .outlet-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .outlet-container::before {
        content: '';
        position: absolute;
        top: -10%;
        right: -10%;
        width: 200px;
        height: 200px;
        background: rgba(102, 126, 234, 0.1);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    .outlet-container::after {
        content: '';
        position: absolute;
        bottom: -15%;
        left: -5%;
        width: 150px;
        height: 150px;
        background: rgba(78, 205, 196, 0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite reverse;
    }

    .outlet-header-card {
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

    .outlet-header-card::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -15%;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 7s ease-in-out infinite;
    }

    .outlet-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 3;
    }

    .outlet-title-section {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .outlet-icon {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .outlet-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .outlet-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        margin: 0.5rem 0 0 0;
    }

    .btn-add-outlet {
        background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
        border: none;
        border-radius: 50px;
        padding: 1rem 2rem;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 8px 20px rgba(78, 205, 196, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-add-outlet:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 15px 35px rgba(78, 205, 196, 0.4);
        color: white;
        text-decoration: none;
    }

    .outlet-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        position: relative;
        z-index: 2;
        overflow: hidden;
    }

    .outlet-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #4ecdc4 0%, #44bd87 50%, #667eea 100%);
    }

    .outlet-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }

    .stat-card {
        background: linear-gradient(135deg, #f8f9ff 0%, #e8f2ff 100%);
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        border-left: 4px solid;
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
    }

    .stat-card.total {
        border-left-color: #667eea;
    }

    .stat-card.active {
        border-left-color: #44bd87;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #2d3436;
        display: block;
        margin-bottom: 0.3rem;
    }

    .stat-label {
        color: #636e72;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .table {
        margin-bottom: 0;
        border-radius: 0;
    }

    .table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .table thead th {
        border: none;
        padding: 1.2rem 1.5rem;
        font-weight: 700;
        font-size: 0.95rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .table tbody td {
        padding: 1.2rem 1.5rem;
        vertical-align: middle;
        border-top: 1px solid #f1f3f4;
        font-size: 0.95rem;
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background: linear-gradient(135deg, #f8f9ff 0%, #e8f2ff 100%);
        transform: scale(1.01);
    }

    .outlet-name {
        font-weight: 600;
        color: #2d3436;
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .outlet-name::before {
        content: '';
        width: 12px;
        height: 12px;
        background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
        border-radius: 50%;
        flex-shrink: 0;
    }

    .outlet-address {
        color: #636e72;
        line-height: 1.4;
    }

    .outlet-id {
        font-weight: 700;
        color: #667eea;
        background: rgba(102, 126, 234, 0.1);
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .btn-action {
        border-radius: 25px;
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .btn-edit {
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        color: white;
        text-decoration: none;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(253, 160, 133, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        color: white;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(238, 90, 36, 0.4);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #636e72;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #ddd;
        margin-bottom: 1.5rem;
    }

    .empty-state-title {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #2d3436;
    }

    .empty-state-text {
        font-size: 1rem;
        line-height: 1.6;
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

    @media (max-width: 768px) {
        .outlet-header {
            flex-direction: column;
            gap: 1.5rem;
            text-align: center;
        }

        .outlet-title {
            font-size: 1.8rem;
        }

        .outlet-stats {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
            gap: 0.3rem;
        }

        .btn-action {
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
        }

        .table-responsive {
            border-radius: 15px;
        }
    }
</style>
@endsection

@section('content')
<div class="outlet-container">
    <div class="container">
        <!-- Header Card -->
        <div class="outlet-header-card">
            <div class="outlet-header">
                <div class="outlet-title-section">
                    <div class="outlet-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <div>
                        <h1 class="outlet-title">Kelola Outlet</h1>
                        <p class="outlet-subtitle">Manajemen cabang laundry Anda</p>
                    </div>
                </div>
                <a href="{{ url('outlets/create') }}" class="btn-add-outlet">
                    <i class="fas fa-plus"></i>
                    Tambah Outlet Baru
                </a>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="outlet-card">
            <!-- Statistics -->
            <div class="outlet-stats">
                <div class="stat-card total">
                    <span class="stat-number">{{ count($outlets) }}</span>
                    <span class="stat-label">Total Outlet</span>
                </div>
                <div class="stat-card active">
                    <span class="stat-number">{{ count($outlets) }}</span>
                    <span class="stat-label">Outlet Aktif</span>
                </div>
            </div>

            <!-- Table -->
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>ID Outlet</th>
                                <th>Nama Outlet</th>
                                <th>Alamat Lengkap</th>
                                <th width="200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($outlets as $outlet)
                            <tr>
                                <td>
                                    <span class="outlet-id">#{{ str_pad($outlet->id, 3, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td>
                                    <div class="outlet-name">
                                        {{ $outlet->name }}
                                    </div>
                                </td>
                                <td>
                                    <div class="outlet-address">
                                        <i class="fas fa-map-marker-alt me-2" style="color: #636e72;"></i>
                                        {{ $outlet->address }}
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ url('outlets/'.$outlet->id.'/edit') }}" class="btn-action btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ url('outlets/'.$outlet->id) }}" method="POST" style="display:inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus outlet ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-store-slash"></i>
                                    </div>
                                    <div class="empty-state-title">Belum Ada Outlet</div>
                                    <div class="empty-state-text">
                                        Mulai dengan menambahkan outlet pertama untuk laundry Anda.<br>
                                        Klik tombol "Tambah Outlet Baru" untuk memulai.
                                    </div>
                                    <a href="{{ url('outlets/create') }}" class="btn-add-outlet">
                                        <i class="fas fa-plus"></i>
                                        Tambah Outlet Sekarang
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection