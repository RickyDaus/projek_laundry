<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;
use App\Helpers\LogActivity; // ✅ tambahkan ini

class PackageController extends Controller
{
    public function index() {
        $packages = Package::all();
        return view('packages.index', compact('packages'));
    }

    public function create() {
        return view('packages.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'type' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        $package = Package::create($request->all());

        // ✅ logging
        LogActivity::add('create', 'Package', 'Tambah paket: '.$package->name);

        return redirect()->route('packages.index')->with('success', 'Paket berhasil ditambahkan');
    }

    public function edit(Package $package) {
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package) {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'type' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        $package->update($request->all());

        // ✅ logging
        LogActivity::add('update', 'Package', 'Update paket: '.$package->name);

        return redirect()->route('packages.index')->with('success', 'Paket berhasil diperbarui');
    }

    public function destroy(Package $package) {
        $package->delete();

        // ✅ logging
        LogActivity::add('delete', 'Package', 'Hapus paket: '.$package->name);

        return redirect()->route('packages.index')->with('success', 'Paket berhasil dihapus');
    }
}
