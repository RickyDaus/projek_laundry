@extends('layouts.app')

@section('styles')
<style>
    .packages-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
        border-radius: 20px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .packages-container::before {
        content: '';
        position: absolute;
        top: -8%;
        right: -12%;
        width: 250px;
        height: 250px;
        background: rgba(78, 205, 196, 0.15);
        border-radius: 50%;
        animation: float 9s ease-in-out infinite;
    }

    .packages-container::after {
        content: '';
        position: absolute;
        bottom: -18%;
        left: -8%;
        width: 180px;
        height: 180px;
        background: rgba(102, 126, 234, 0.12);
        border-radius: 50%;
        animation: float 7s ease-in-out infinite reverse;
    }

    .packages-header-card {
        background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
        color: white;
        border-radius: 20px;
        padding: 2.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 20px 40px rgba(78, 205, 196, 0.3);
        position: relative;
        overflow: hidden;
        z-index: 2;
    }

    .packages-header-card::before {
        content: '';
        position: absolute;
        top: -25%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.12);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    .packages-header-card::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -12%;
        width: 140px;
        height: 140px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite reverse;
    }

    .packages-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 3;
    }

    .packages-title-section {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .packages-icon {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .packages-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .packages-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        margin: 0.5rem 0 0 0;
    }

    .btn-add-package {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 50px;
        padding: 1rem 2rem;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-add-package:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .alert-success-custom {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        border: 1px solid #c3e6cb;
        color: #155724;
        padding: 1rem 1.5rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
        animation: slideDown 0.5s ease-out;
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

    .packages-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        position: relative;
        z-index: 2;
        overflow: hidden;
    }

    .packages-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #4ecdc4 0%, #44bd87 50%, #667eea 100%);
    }

    .packages-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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
        border-left-color: #4ecdc4;
    }

    .stat-card.kiloan {
        border-left-color: #667eea;
    }

    .stat-card.satuan {
        border-left-color: #f39c12;
    }

    .stat-card.express {
        border-left-color: #e74c3c;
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

    .packages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .package-card {
        background: white;
        border-radius: 18px;
        padding: 1.8rem;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
    }

    .package-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #4ecdc4, #44bd87);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .package-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        border-color: #4ecdc4;
    }

    .package-card:hover::before {
        transform: scaleX(1);
    }

    .package-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .package-id {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .package-type {
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .package-type.kiloan {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
    }

    .package-type.satuan {
        background: rgba(243, 156, 18, 0.1);
        color: #f39c12;
    }

    .package-type.express {
        background: rgba(231, 76, 60, 0.1);
        color: #e74c3c;
    }

    .package-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .package-price {
        font-size: 1.8rem;
        font-weight: 700;
        background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
    }

    .package-description {
        color: #636e72;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
    }

    .package-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .btn-action {
        border-radius: 25px;
        padding: 0.5rem 1.2rem;
        font-size: 0.85rem;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none;
        min-width: 80px;
        justify-content: center;
    }

    .btn-edit {
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        color: white;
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

    .table-view-toggle {
        display: flex;
        justify-content: center;
        margin-bottom: 2rem;
    }

    .toggle-btn {
        background: white;
        border: 2px solid #e9ecef;
        padding: 0.8rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .toggle-btn:first-child {
        border-radius: 25px 0 0 25px;
    }

    .toggle-btn:last-child {
        border-radius: 0 25px 25px 0;
        border-left: none;
    }

    .toggle-btn.active {
        background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
        color: white;
        border-color: #4ecdc4;
    }

    .toggle-btn:not(.active):hover {
        background: #f8f9fa;
        border-color: #4ecdc4;
        color: #4ecdc4;
    }

    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        display: none;
    }

    .table-container.active {
        display: block;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead {
        background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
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

    @keyframes float {
        0%, 100% { 
            transform: translateY(0px) rotate(0deg); 
        }
        50% { 
            transform: translateY(-18px) rotate(4deg); 
        }
    }

    @media (max-width: 768px) {
        .packages-header {
            flex-direction: column;
            gap: 1.5rem;
            text-align: center;
        }

        .packages-title {
            font-size: 1.8rem;
        }

        .packages-stats {
            grid-template-columns: 1fr;
        }

        .packages-grid {
            grid-template-columns: 1fr;
        }

        .package-actions {
            flex-direction: column;
            gap: 0.3rem;
        }

        .toggle-btn {
            flex: 1;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="packages-container">
    <div class="container">
        <!-- Header Card -->
        <div class="packages-header-card">
            <div class="packages-header">
                <div class="packages-title-section">
                    <div class="packages-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <h1 class="packages-title">Kelola Paket</h1>
                        <p class="packages-subtitle">Atur paket layanan dan harga laundry Anda</p>
                    </div>
                </div>
                <a href="{{ route('packages.create') }}" class="btn-add-package">
                    <i class="fas fa-plus"></i>
                    Tambah Paket Baru
                </a>
            </div>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
            <div class="alert-success-custom">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Main Content Card -->
        <div class="packages-card">
            <!-- Statistics -->
            <div class="packages-stats">
                <div class="stat-card total">
                    <span class="stat-number">{{ count($packages) }}</span>
                    <span class="stat-label">Total Paket</span>
                </div>
                <div class="stat-card kiloan">
                    <span class="stat-number">{{ $packages->where('type', 'kiloan')->count() }}</span>
                    <span class="stat-label">Paket Kiloan</span>
                </div>
                <div class="stat-card satuan">
                    <span class="stat-number">{{ $packages->where('type', 'satuan')->count() }}</span>
                    <span class="stat-label">Paket Satuan</span>
                </div>
                <div class="stat-card express">
                    <span class="stat-number">{{ $packages->where('type', 'express')->count() }}</span>
                    <span class="stat-label">Paket Express</span>
                </div>
            </div>

            <!-- View Toggle -->
            <div class="table-view-toggle">
                <button class="toggle-btn active" onclick="showCardView()">
                    <i class="fas fa-th-large"></i>
                    Tampilan Kartu
                </button>
                <button class="toggle-btn" onclick="showTableView()">
                    <i class="fas fa-list"></i>
                    Tampilan Tabel
                </button>
            </div>

            <!-- Card View -->
            <div id="cardView" class="packages-grid">
                @forelse ($packages as $package)
                    <div class="package-card">
                        <div class="package-header">
                            <span class="package-id">#{{ str_pad($package->id, 3, '0', STR_PAD_LEFT) }}</span>
                            <span class="package-type {{ strtolower($package->type) }}">{{ $package->type }}</span>
                        </div>
                        <h3 class="package-name">{{ $package->name }}</h3>
                        <div class="package-price">Rp {{ number_format($package->price, 0, ',', '.') }}</div>
                        <p class="package-description">{{ $package->description ?: 'Tidak ada deskripsi' }}</p>
                        <div class="package-actions">
                            <a href="{{ route('packages.edit', $package->id) }}" class="btn-action btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('packages.destroy', $package->id) }}" method="POST" style="display: inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus paket ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <div class="empty-state-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div class="empty-state-title">Belum Ada Paket Layanan</div>
                        <div class="empty-state-text">
                            Mulai dengan menambahkan paket layanan pertama untuk laundry Anda.<br>
                            Buat paket kiloan, satuan, atau express sesuai kebutuhan bisnis.
                        </div>
                        <a href="{{ route('packages.create') }}" class="btn-add-package">
                            <i class="fas fa-plus"></i>
                            Tambah Paket Sekarang
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Table View -->
            <div id="tableView" class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Paket</th>
                            <th>Nama Paket</th>
                            <th>Harga</th>
                            <th>Tipe Layanan</th>
                            <th>Deskripsi</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($packages as $package)
                            <tr>
                                <td>
                                    <span class="package-id">#{{ str_pad($package->id, 3, '0', STR_PAD_LEFT) }}</span>
                                </td>
                                <td>
                                    <strong>{{ $package->name }}</strong>
                                </td>
                                <td>
                                    <strong style="color: #4ecdc4;">Rp {{ number_format($package->price, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    <span class="package-type {{ strtolower($package->type) }}">{{ $package->type }}</span>
                                </td>
                                <td>{{ Str::limit($package->description ?: 'Tidak ada deskripsi', 50) }}</td>
                                <td>
                                    <div class="package-actions">
                                        <a href="{{ route('packages.edit', $package->id) }}" class="btn-action btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('packages.destroy', $package->id) }}" method="POST" style="display: inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus paket ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-box-open"></i>
                                    </div>
                                    <div class="empty-state-title">Belum Ada Paket Layanan</div>
                                    <div class="empty-state-text">
                                        Mulai dengan menambahkan paket layanan pertama untuk laundry Anda.
                                    </div>
                                    <a href="{{ route('packages.create') }}" class="btn-add-package">
                                        <i class="fas fa-plus"></i>
                                        Tambah Paket Sekarang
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

<script>
function showCardView() {
    document.getElementById('cardView').style.display = 'grid';
    document.getElementById('tableView').classList.remove('active');
    
    // Update toggle buttons
    document.querySelectorAll('.toggle-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
}

function showTableView() {
    document.getElementById('cardView').style.display = 'none';
    document.getElementById('tableView').classList.add('active');
    
    // Update toggle buttons
    document.querySelectorAll('.toggle-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
}
</script>
@endsection