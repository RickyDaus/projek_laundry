<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use Illuminate\Http\Request;
use App\Helpers\LogActivity; // ✅ tambahkan

class OutletController extends Controller
{
    public function index()
    {
        $outlets = Outlet::all();
        return view('outlets.index', compact('outlets'));
    }

    public function create()
    {
        return view('outlets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
        ]);

        $outlet = Outlet::create($request->all());

        // ✅ logging
        LogActivity::add('create', 'Outlet', 'Tambah outlet: '.$outlet->name);

        return redirect()->route('outlets.index')->with('success', 'Outlet berhasil ditambahkan');
    }

    public function edit($id)
    {
        $outlet = Outlet::findOrFail($id);
        return view('outlets.edit', compact('outlet'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
        ]);

        $outlet = Outlet::findOrFail($id);
        $outlet->update($request->all());

        // ✅ logging
        LogActivity::add('update', 'Outlet', 'Update outlet: '.$outlet->name);

        return redirect()->route('outlets.index')->with('success', 'Outlet berhasil diupdate');
    }

    public function destroy($id)
    {
        $outlet = Outlet::findOrFail($id);
        $outletName = $outlet->name;
        $outlet->delete();

        // ✅ logging
        LogActivity::add('delete', 'Outlet', 'Hapus outlet: '.$outletName);

        return redirect()->route('outlets.index')->with('success', 'Outlet berhasil dihapus');
    }
}
