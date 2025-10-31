<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Customer;
use App\Models\Outlet;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\LogActivity;

class TransactionController extends Controller
{
    /**
     * Menampilkan daftar transaksi dengan filter dan pencarian
     */
    public function index(Request $request)
    {
        $query = Transaction::with('customer', 'outlet', 'items.package')->latest();

        // Filter berdasarkan pencarian nama customer atau ID transaksi
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('customer', function($customerQuery) use ($search) {
                    $customerQuery->where('name', 'like', '%' . $search . '%');
                })
                ->orWhere('id', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan outlet (optional - bisa ditambahkan jika diperlukan)
        if ($request->filled('outlet_id')) {
            $query->where('outlet_id', $request->outlet_id);
        }

        // Filter berdasarkan status pembayaran (optional)
        if ($request->filled('status_payment')) {
            $query->where('status_payment', $request->status_payment);
        }

        $transactions = $query->get();

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Form tambah transaksi
     */
    public function create()
    {
        $customers = Customer::orderBy('name', 'asc')->get();
        $outlets   = Outlet::orderBy('name', 'asc')->get();
        $packages  = Package::orderBy('name', 'asc')->get();

        return view('transactions.create', compact('customers', 'outlets', 'packages'));
    }

    /**
     * Simpan transaksi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'outlet_id'   => 'required|exists:outlets,id',
            'package_id'  => 'required|array|min:1',
            'package_id.*'=> 'required|exists:packages,id',
            'qty'         => 'required|array|min:1',
            'qty.*'       => 'required|integer|min:1',
        ], [
            'customer_id.required' => 'Customer harus dipilih',
            'outlet_id.required' => 'Outlet harus dipilih',
            'package_id.required' => 'Minimal harus memilih 1 paket',
            'package_id.*.required' => 'Paket tidak boleh kosong',
            'qty.*.min' => 'Quantity minimal 1',
        ]);

        DB::beginTransaction();
        try {
            // Buat transaksi baru
            $trx = Transaction::create([
                'customer_id' => $request->customer_id,
                'outlet_id'   => $request->outlet_id,
                'status'      => 'received',
                'status_payment' => 'belum_dibayar',
                'total'       => 0
            ]);

            $total = 0;

            // Simpan item transaksi
            foreach ($request->package_id as $i => $pkgId) {
                $pkg = Package::findOrFail($pkgId);
                $qty = (int) $request->qty[$i];
                $sub = $pkg->price * $qty;

                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'package_id'     => $pkgId,
                    'qty'            => $qty,
                    'price'          => $pkg->price,
                    'subtotal'       => $sub
                ]);

                $total += $sub;
            }

            // Update total transaksi
            $trx->update(['total' => $total]);

            // Log aktivitas
            LogActivity::add('create', 'Transaction', 'Transaksi baru ID: '.$trx->id.' dengan total Rp '.number_format($total, 0, ',', '.'));
            
            DB::commit();

            return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dibuat dengan total Rp '.number_format($total, 0, ',', '.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan transaksi: '.$e->getMessage());
        }
    }

    /**
     * Menampilkan detail transaksi
     */
    public function show($id)
    {
        $transaction = Transaction::with('customer', 'outlet', 'items.package')->findOrFail($id);
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Form edit status dan pembayaran
     */
    public function edit($id)
    {
        $transaction = Transaction::with('customer', 'outlet', 'items.package')->findOrFail($id);
        return view('transactions.edit', compact('transaction'));
    }

    /**
     * Update status dan pembayaran transaksi
     */
    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $request->validate([
            'status'  => 'required|in:received,processing,done',
            'status_payment' => 'required|in:belum_dibayar,lunas',
        ], [
            'status.required' => 'Status harus dipilih',
            'status.in' => 'Status tidak valid',
            'status_payment.required' => 'Status pembayaran harus dipilih',
            'status_payment.in' => 'Status pembayaran tidak valid',
        ]);

        $oldStatus = $transaction->status;
        $oldPayment = $transaction->status_payment;

        $transaction->update([
            'status'  => $request->status,
            'status_payment' => $request->status_payment
        ]);

        // Log perubahan
        $statusText = $oldStatus != $request->status ? 'Status diubah dari '.$oldStatus.' ke '.$request->status : '';
        $paidText = $oldPayment != $request->status_payment ? 'Pembayaran: '.($request->status_payment == 'lunas' ? 'LUNAS' : 'BELUM BAYAR') : '';
        
        LogActivity::add(
            'update',
            'Transaction',
            'Update transaksi ID: '.$transaction->id.' - '.$statusText.' '.$paidText
        );

        return redirect()->route('transactions.index')->with('success', 'Status transaksi berhasil diperbarui');
    }

    /**
     * Hapus transaksi beserta itemnya
     */
    public function destroy($id)
    {
        try {
            $trx = Transaction::findOrFail($id);
            $trxId = $trx->id;
            
            // Hapus items terlebih dahulu
            $trx->items()->delete();
            
            // Hapus transaksi
            $trx->delete();

            LogActivity::add('delete', 'Transaction', 'Hapus transaksi ID: '.$trxId);

            return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus transaksi: '.$e->getMessage());
        }
    }

    /**
     * Cetak / Print transaksi
     */
    public function print($id)
    {
        $transaction = Transaction::with('customer', 'outlet', 'items.package')->findOrFail($id);
        return view('transactions.print', compact('transaction'));
    }
}