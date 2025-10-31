<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #eee; }
        .summary { margin-top: 10px; }
        .summary p { margin: 2px 0; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Laporan Transaksi Laundry</h2>
    <p>Periode: <strong>{{ $start }}</strong> s/d <strong>{{ $end }}</strong></p>

    <div class="summary">
        <p>Total Pendapatan: Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <p>Total Transaksi: {{ $totalOrders }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Outlet</th>
                <th>Total</th>
                <th>Status</th>
                <th>Pembayaran</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $trx->customer->name ?? '-' }}</td>
                    <td>{{ $trx->outlet->name ?? '-' }}</td>
                    <td>Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($trx->status) }}</td>
                    <td>{{ strtoupper($trx->status_payment) }}</td>
                    <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
