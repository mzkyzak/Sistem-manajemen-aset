<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function __construct() {
        $this->middleware('auth');
    }

    public function index() {
        $assets = Asset::latest()->get();
        return view('assets.index', compact('assets'));
    }

    public function create() {
        return view('assets.create');
    }

    public function store(Request $request) {
        $request->validate([
            'asset_code' => 'required|unique:assets',
            'name' => 'required',
            'location' => 'required',
            'condition' => 'required',
            'status' => 'required',
        ]);

        Asset::create($request->all());
        return redirect()->route('assets.index')->with('status', 'Aset Berhasil Ditambahkan!');
    }

    public function show(Asset $asset) {
        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset) {
        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, Asset $asset) {
        $request->validate([
            'asset_code' => 'required|unique:assets,asset_code,' . $asset->id,
            'name' => 'required',
            'location' => 'required',
            'condition' => 'required',
            'status' => 'required',
        ]);

        $asset->update($request->all());
        return redirect()->route('assets.index')->with('status', 'Data Aset Berhasil Diperbarui!');
    }

    // Hapus Aset
    public function destroy(Asset $asset) {
        $asset->delete();
        return redirect()->route('assets.index')->with('status', 'Aset Berhasil Dihapus!');
    }
}
