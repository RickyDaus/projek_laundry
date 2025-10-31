<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi #{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            line-height: 1.6;
            color: #000;
            background: #fff;
            padding: 20px;
            max-width: 400px;
            margin: 0 auto;
        }

        .receipt-container {
            border: 2px solid #000;
            padding: 20px;
            background: #fff;
        }

        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .company-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .company-tagline {
            font-size: 11px;
            font-style: italic;
            margin-bottom: 10px;
        }

        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            text-decoration: underline;
        }

        .section {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #000;
        }

        .section:last-of-type {
            border-bottom: none;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 12px;
        }

        .info-label {
            font-weight: bold;
            width: 120px;
        }

        .info-value {
            flex: 1;
            text-align: right;
        }

        .transaction-id {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
            letter-spacing: 2px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        .items-table thead {
            border-bottom: 2px solid #000;
            border-top: 2px solid #000;
        }

        .items-table th {
            padding: 8px 5px;
            text-align: left;
            font-weight: bold;
            font-size: 12px;
        }

        .items-table td {
            padding: 8px 5px;
            font-size: 12px;
            border-bottom: 1px dotted #ccc;
        }

        .items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .item-name {
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-section {
            border-top: 2px solid #000;
            padding-top: 10px;
            margin-top: 10px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .total-row.grand-total {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px double #000;
        }

        .status-section {
            background: #f0f0f0;
            padding: 10px;
            margin: 15px 0;
            border: 1px solid #000;
        }

        .status-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 12px;
        }

        .status-value {
            font-weight: bold;
        }

        .status-value.received {
            color: #0984e3;
        }

        .status-value.processing {
            color: #f39c12;
        }

        .status-value.done {
            color: #00b894;
        }

        .status-value.paid {
            color: #00b894;
        }

        .status-value.unpaid {
            color: #d63031;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px dashed #000;
        }

        .thank-you {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .footer-note {
            font-size: 10px;
            font-style: italic;
            margin-top: 10px;
        }

        .barcode {
            text-align: center;
            font-size: 24px;
            letter-spacing: 3px;
            margin: 15px 0;
            font-family: 'Libre Barcode 128', cursive;
        }

        @media print {
            body {
                padding: 0;
                margin: 0;
            }

            .receipt-container {
                border: none;
                padding: 10px;
            }

            @page {
                size: 80mm auto;
                margin: 0;
            }
        }

        @media screen {
            .no-print {
                text-align: center;
                margin-top: 20px;
            }

            .btn-print {
                background: #667eea;
                color: white;
                border: none;
                padding: 10px 30px;
                font-size: 14px;
                border-radius: 5px;
                cursor: pointer;
                font-family: Arial, sans-serif;
            }

            .btn-print:hover {
                background: #5568d3;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <!-- Header -->
        <div class="header">
            <div class="company-name">LAUNDRY SYSTEM</div>
            <div class="company-tagline">Bersih, Rapi, dan Wangi</div>
            <div class="receipt-title">STRUK TRANSAKSI</div>
        </div>

        <!-- Transaction ID -->
        <div class="transaction-id">
            #{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}
        </div>

        <!-- Transaction Info -->
        <div class="section">
            <div class="info-row">
                <span class="info-label">Tanggal</span>
                <span class="info-value">{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Outlet</span>
                <span class="info-value">{{ $transaction->outlet->name ?? '-' }}</span>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="section">
            <div class="info-row">
                <span class="info-label">Customer</span>
                <span class="info-value">{{ $transaction->customer->name ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Telepon</span>
                <span class="info-value">{{ $transaction->customer->phone ?? '-' }}</span>
            </div>
            @if($transaction->customer->address)
            <div class="info-row">
                <span class="info-label">Alamat</span>
                <span class="info-value">{{ Str::limit($transaction->customer->address, 30) }}</span>
            </div>
            @endif
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Item</th>
                    <th style="width: 15%;" class="text-center">Qty</th>
                    <th style="width: 35%;" class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->items as $item)
                <tr>
                    <td>
                        <div class="item-name">{{ $item->package->name ?? '-' }}</div>
                        <div style="font-size: 10px; color: #666;">
                            @ Rp {{ number_format($item->price, 0, ',', '.') }}
                        </div>
                    </td>
                    <td class="text-center">{{ $item->qty }}x</td>
                    <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total Section -->
        <div class="total-section">
            <div class="total-row">
                <span>Subtotal</span>
                <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
            </div>
            <div class="total-row">
                <span>Diskon</span>
                <span>Rp 0</span>
            </div>
            <div class="total-row grand-total">
                <span>TOTAL BAYAR</span>
                <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Status Section -->
        <div class="status-section">
            <div class="status-row">
                <span>Status Pesanan:</span>
                <span class="status-value {{ $transaction->status }}">
                    @if($transaction->status == 'received')
                        DITERIMA
                    @elseif($transaction->status == 'processing')
                        PROSES
                    @elseif($transaction->status == 'done')
                        SELESAI
                    @else
                        {{ strtoupper($transaction->status) }}
                    @endif
                </span>
            </div>
            <div class="status-row">
                <span>Status Pembayaran:</span>
                <span class="status-value {{ $transaction->status_payment == 'lunas' ? 'paid' : 'unpaid' }}">
                    {{ $transaction->status_payment == 'lunas' ? 'LUNAS' : 'BELUM LUNAS' }}
                </span>
            </div>
        </div>

        <!-- Barcode Simulation -->
        <div class="barcode">
            *{{ str_pad($transaction->id, 8, '0', STR_PAD_LEFT) }}*
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="thank-you">TERIMA KASIH</div>
            <div style="font-size: 11px; margin: 10px 0;">
                Barang yang sudah dicuci<br>
                tidak dapat dikembalikan
            </div>
            <div class="footer-note">
                Simpan struk ini sebagai bukti pengambilan
            </div>
            <div class="footer-note" style="margin-top: 10px;">
                {{ now()->format('d F Y, H:i:s') }}
            </div>
        </div>
    </div>

    <!-- Print Button (only visible on screen) -->
    <div class="no-print">
        <button onclick="window.print()" class="btn-print">
            🖨️ Cetak Struk
        </button>
        <button onclick="window.close()" class="btn-print" style="background: #636e72; margin-left: 10px;">
            ✖️ Tutup
        </button>
    </div>

    <script>
        // Auto print when page loads (optional - can be removed if not needed)
        // window.onload = function() {
        //     window.print();
        // };
    </script>
</body>
</html>