<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Helpers\LogActivity; // ✅ tambahkan

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'required|string|max:20',
            'address'=> 'required|string',
            'email'  => 'nullable|email|unique:customers,email',
        ]);

        $customer = Customer::create($request->all());

        // ✅ logging
        LogActivity::add('create', 'Customer', 'Tambah customer: '.$customer->name);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'required|string|max:20',
            'address'=> 'required|string',
            'email'  => 'nullable|email|unique:customers,email,'.$id,
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($request->all());

        // ✅ logging
        LogActivity::add('update', 'Customer', 'Update customer: '.$customer->name);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil diupdate');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customerName = $customer->name;
        $customer->delete();

        // ✅ logging
        LogActivity::add('delete', 'Customer', 'Hapus customer: '.$customerName);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus');
    }
}
