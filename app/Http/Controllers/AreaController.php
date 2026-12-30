<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;
use App\Models\Supplier;

class AreaController extends Controller
{
public function index()
{
    $rekapArea = Supplier::withCount('areas')
        ->orderBy('nama_supplier')
        ->get();

    $areas = Area::latest()->get();

    return view('area.index', compact('areas', 'rekapArea'));
}

    public function create()
{
    $suppliers = Supplier::orderBy('nama_supplier')->get();

    return view('area.create', compact('suppliers'));
}

    public function store(Request $request)
    {
        Area::create($this->validated($request));
        return redirect()->route('area.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Area $area)
{
    $suppliers = Supplier::orderBy('nama_supplier')->get();

    return view('area.edit', compact('area', 'suppliers'));
}

    public function update(Request $request, Area $area)
    {
        $area->update($this->validated($request));
        return redirect()->route('area.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy(Area $area)
    {
        $area->delete();
        return redirect()->route('area.index')->with('success', 'Data berhasil dihapus');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'kode_area'    => 'required|string|max:20',
            'jenis'        => 'required|in:Meja Baca,Bilik Baca',
            'nomor_lantai' => 'required|integer|min:1|max:20',
            'status'       => 'required|in:Tersedia,Terpakai',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        $data['stopkontak'] = $request->boolean('stopkontak');
        $data['wifi'] = $request->boolean('wifi');

        return $data;
    }
}