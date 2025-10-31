{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('styles')
    <style>
        .dashboard-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: calc(100vh - 200px);
            padding: 2rem 0;
            border-radius: 20px;
            margin-bottom: 2rem;
        }

        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 3rem;
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .welcome-card::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            animation: float 4s ease-in-out infinite reverse;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .welcome-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .welcome-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 0;
        }

        .role-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 1rem;
        }

        .menu-grid {
            display: grid;
            gap: 2rem;
            margin-top: 2rem;
        }

        .menu-grid.admin {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }

        .menu-grid.kasir {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }

        .menu-grid.owner {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin: 2rem auto;
        }

        .menu-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
            border: none;
            display: block;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .menu-card:hover::before {
            transform: scaleX(1);
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            text-decoration: none;
            color: inherit;
        }

        .menu-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
            position: relative;
        }

        .menu-icon.outlets {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        }

        .menu-icon.packages {
            background: linear-gradient(135deg, #4ecdc4 0%, #44bd87 100%);
        }

        .menu-icon.customers {
            background: linear-gradient(135deg, #45b7d1 0%, #96ceb4 100%);
        }

        .menu-icon.transactions {
            background: linear-gradient(135deg, #f9ca24 0%, #f39c12 100%);
        }

        .menu-icon.reports {
            background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);
        }

        .menu-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
            color: #2d3436;
        }

        .menu-description {
            text-align: center;
            color: #636e72;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .menu-stats {
            text-align: center;
            padding: 2rem 0 1rem;
            /* biar angka agak turun */
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2d3436;
            display: block;
            margin-bottom: 0.3rem;
        }

        .stat-label {
            font-size: 0.95rem;
            color: #636e72;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .quick-actions {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-top: 3rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .quick-actions h3 {
            color: #2d3436;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .quick-btn {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0.8rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 0.5rem;
            text-decoration: none;
            display: inline-block;
        }

        .quick-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(116, 185, 255, 0.4);
            color: white;
            text-decoration: none;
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
            .welcome-title {
                font-size: 2rem;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .menu-card {
                padding: 2rem 1.5rem;
            }
        }
    </style>
@endsection

@section('content')
    <div class="dashboard-container">
        <div class="container">
            <!-- Welcome Card -->
            <div class="welcome-card">
                <div class="welcome-content">
                    <h1 class="welcome-title">
                        <i class="fas fa-wave-square me-3"></i>
                        Selamat Datang!
                    </h1>
                    <p class="welcome-subtitle">{{ Auth::user()->name }}</p>
                    <span class="role-badge">
                        <i class="fas fa-user-tag me-2"></i>
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>
            </div>

            <!-- Menu Grid -->
            @if (Auth::user()->role == 'admin')
                <div class="menu-grid admin">
                    <a href="{{ url('outlets') }}" class="menu-card">
                        <div class="menu-icon outlets">
                            <i class="fas fa-store"></i>
                        </div>
                        <h3 class="menu-title">Kelola Outlet</h3>
                        <p class="menu-description">
                            Manajemen outlet laundry, lokasi, dan pengaturan cabang
                        </p>
                        <div class="menu-stats">
                            <span class="stat-number">{{ $data['outlets']['count'] ?? 0 }}</span>
                            <span class="stat-label">Total Outlet</span>
                        </div>
                    </a>

                    <a href="{{ url('packages') }}" class="menu-card">
                        <div class="menu-icon packages">
                            <i class="fas fa-box"></i>
                        </div>
                        <h3 class="menu-title">Kelola Paket</h3>
                        <p class="menu-description">
                            Atur paket layanan, harga, dan jenis layanan laundry
                        </p>
                        <div class="menu-stats">
                            <span class="stat-number">{{ $data['packages']['count'] ?? 0 }}</span>
                            <span class="stat-label">Paket Layanan</span>
                        </div>
                    </a>

                    <a href="{{ url('customers') }}" class="menu-card">
                        <div class="menu-icon customers">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="menu-title">Kelola Pelanggan</h3>
                        <p class="menu-description">
                            Database pelanggan, riwayat, dan manajemen member
                        </p>
                        <div class="menu-stats">
                            <span class="stat-number">{{ $data['customers']['count'] ?? 0 }}</span>
                            <span class="stat-label">Total Pelanggan</span>
                        </div>
                    </a>

                    <a href="{{ url('transactions') }}" class="menu-card">
                        <div class="menu-icon transactions">
                            <i class="fas fa-cash-register"></i>
                        </div>
                        <h3 class="menu-title">Transaksi</h3>
                        <p class="menu-description">
                            Kelola transaksi, pembayaran, dan status pesanan
                        </p>
                        <div class="menu-stats">
                            <span class="stat-number">{{ $data['transactions']['today'] ?? 0 }}</span>
                            <span class="stat-label">Transaksi Hari Ini</span>
                        </div>
                    </a>

                    <a href="{{ route('report.index') }}" class="menu-card">
                                <div class="menu-icon reports"><i class="fas fa-chart-line"></i></div>
                                <h3 class="menu-title">Laporan</h3>
                                <p class="menu-description">Lihat laporan pendapatan & transaksi</p>
                                <div class="menu-stats">
                                    <span
                                        class="stat-number">{{ number_format($data['reports']['total_revenue'] ?? 0) }}</span>
                                    <span class="stat-label">Total Pendapatan</span>
                                </div>
                            </a>

                    <a href="{{ route('activity.logs') }}" class="menu-card">
                        <div class="menu-icon logs">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3 class="menu-title">Log Aktivitas</h3>
                        <p class="menu-description">
                            Lihat riwayat aktivitas pengguna di sistem
                        </p>
                        <div class="menu-stats">
                            <span class="stat-number">{{ $data['activity_logs']['today'] ?? 0 }}</span>
                            <span class="stat-label">Aktivitas Hari Ini</span>
                        </div>
                    </a>
                </div>
            @endif

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h3><i class="fas fa-bolt me-2"></i>Aksi Cepat</h3>
                <div class="text-center">
                    @if (Auth::user()->role == 'admin')
                        <a href="{{ url('transactions/create') }}" class="quick-btn">
                            <i class="fas fa-plus me-2"></i>Transaksi Baru
                        </a>
                        <a href="{{ url('customers/create') }}" class="quick-btn">
                            <i class="fas fa-user-plus me-2"></i>Tambah Pelanggan
                        </a>
                        <a href="{{ url('packages/create') }}" class="quick-btn">
                            <i class="fas fa-box me-2"></i>Buat Paket Baru
                        </a>
                    @elseif (Auth::user()->role == 'kasir')
                        <div class="menu-grid kasir">
                            <a href="{{ url('transactions') }}" class="menu-card">
                                <div class="menu-icon transactions"><i class="fas fa-cash-register"></i></div>
                                <h3 class="menu-title">Transaksi</h3>
                                <p class="menu-description">Proses transaksi pelanggan</p>
                                <div class="menu-stats">
                                    <span class="stat-number">{{ $data['transactions']['today'] ?? 0 }}</span>
                                    <span class="stat-label">Transaksi Hari Ini</span>
                                </div>
                            </a>

                            <a href="{{ route('report.index') }}" class="menu-card">
                                <div class="menu-icon reports"><i class="fas fa-chart-line"></i></div>
                                <h3 class="menu-title">Laporan</h3>
                                <p class="menu-description">Lihat laporan pendapatan & transaksi</p>
                                <div class="menu-stats">
                                    <span
                                        class="stat-number">{{ number_format($data['reports']['total_revenue'] ?? 0) }}</span>
                                    <span class="stat-label">Total Pendapatan</span>
                                </div>
                            </a>

                            <a href="{{ url('customers') }}" class="menu-card">
                                <div class="menu-icon customers"><i class="fas fa-users"></i></div>
                                <h3 class="menu-title">Pelanggan</h3>
                                <p class="menu-description">Kelola data pelanggan</p>
                                <div class="menu-stats">
                                    <span class="stat-number">{{ $data['customers']['count'] ?? 0 }}</span>
                                    <span class="stat-label">Total Pelanggan</span>
                                </div>
                            </a>
                        </div>

                        <!-- Quick Actions Kasir -->
                        <div class="quick-actions">
                            <h3><i class="fas fa-bolt me-2"></i>Aksi Cepat</h3>
                            <div class="text-center">
                                <a href="{{ url('transactions/create') }}" class="quick-btn">
                                    <i class="fas fa-plus me-2"></i>Transaksi Baru
                                </a>
                                <a href="{{ url('customers/create') }}" class="quick-btn">
                                    <i class="fas fa-user-plus me-2"></i>Tambah Pelanggan
                                </a>
                            </div>
                        </div>
                    @elseif (Auth::user()->role == 'owner')
                        <div class="menu-grid owner">
                            <a href="{{ route('report.index') }}" class="menu-card">
                                <div class="menu-icon reports"><i class="fas fa-chart-line"></i></div>
                                <h3 class="menu-title">Laporan</h3>
                                <p class="menu-description">Lihat laporan pendapatan & transaksi</p>
                                <div class="menu-stats">
                                    <span
                                        class="stat-number">{{ number_format($data['reports']['total_revenue'] ?? 0) }}</span>
                                    <span class="stat-label">Total Pendapatan</span>
                                </div>
                            </a>

                            <a href="{{ route('activity.logs') }}" class="menu-card">
                                <div class="menu-icon logs"><i class="fas fa-history"></i></div>
                                <h3 class="menu-title">Log Aktivitas</h3>
                                <p class="menu-description">Lihat aktivitas seluruh pengguna</p>
                            </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
