<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Helpers\LogActivity;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            // ambil tanggal dari form, default: awal bulan ini sampai hari ini
            $start = $request->input('start_date', now()->startOfMonth()->toDateString());
            $end   = $request->input('end_date', now()->toDateString());

            // ambil transaksi berdasarkan range tanggal dengan relasi
            $transactions = Transaction::with(['customer', 'outlet', 'items.package'])
                ->whereDate('created_at', '>=', $start)
                ->whereDate('created_at', '<=', $end)
                ->orderBy('created_at', 'desc')
                ->get();

            // hitung total pendapatan & jumlah transaksi
            $totalRevenue = $transactions->sum('total');
            $totalOrders  = $transactions->count();

            // logging aktivitas
            LogActivity::add('view', 'Report', "Lihat laporan dari $start sampai $end");

            return view('report.index', compact('transactions', 'totalRevenue', 'totalOrders', 'start', 'end'));
        } catch (\Exception $e) {
            // Jika ada error, return data kosong
            $transactions = collect();
            $totalRevenue = 0;
            $totalOrders = 0;
            $start = now()->startOfMonth()->toDateString();
            $end = now()->toDateString();
            $allTransactions = collect();

            return view('report.index', compact('transactions', 'totalRevenue', 'totalOrders', 'start', 'end'))
                ->with('error', 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage());
        }
    }

    public function exportPdf(Request $request)
{
    // ambil filter tanggal
    $start = $request->input('start_date', now()->startOfMonth()->toDateString());
    $end   = $request->input('end_date', now()->toDateString());

    // ambil data transaksi
    $transactions = Transaction::with(['customer', 'outlet'])
        ->whereDate('created_at', '>=', $start)
        ->whereDate('created_at', '<=', $end)
        ->orderBy('created_at', 'desc')
        ->get();

    $totalRevenue = $transactions->sum('total');
    $totalOrders  = $transactions->count();

    $pdf = Pdf::loadView('report.pdf', compact('transactions', 'totalRevenue', 'totalOrders', 'start', 'end'))
        ->setPaper('a4', 'landscape');

    return $pdf->download("Laporan_Transaksi_{$start}_sd_{$end}.pdf");
}

}
