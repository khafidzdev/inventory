<?php

namespace App\Http\Controllers\Barang;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SatuanController extends Controller
{
    // tampilkan daftar satuan
    public function index(): View
    {
        $units = Unit::withCount('products')->orderBy('nama')->get();

        return view('dashboards.Satuan.Satuan', compact('units'));
    }

    // form tambah satuan
    public function create(): View
    {
        return view('dashboards.Satuan.SatuanTambah');
    }

    // simpan satuan baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUnit($request);

        Unit::create([
            'nama' => $validated['name'],
            'kode' => strtoupper($validated['code']),
        ]);

        return redirect()->route('units.index')->with('success', 'Satuan berhasil ditambahkan.');
    }

    // form edit satuan
    public function edit(Unit $unit): View
    {
        return view('dashboards.Satuan.SatuanEdit', compact('unit'));
    }

    // perbarui data satuan
    public function update(Request $request, Unit $unit): RedirectResponse
    {
        $validated = $this->validateUnit($request, $unit);

        $unit->update([
            'nama' => $validated['name'],
            'kode' => strtoupper($validated['code']),
        ]);

        return redirect()->route('units.index')->with('success', 'Data satuan berhasil diperbarui.');
    }

    // hapus satuan
    public function destroy(Unit $unit): RedirectResponse
    {
        if ($unit->products()->count() > 0) {
            return back()->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh beberapa produk.');
        }

        $unitName = $unit->nama;
        $unit->delete();

        return redirect()->route('units.index')->with('success', "Satuan {$unitName} berhasil dihapus.");
    }

    // hapus banyak satuan sekaligus
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string'],
        ])['ids'];

        $deleted = 0;
        $skipped = 0;
        foreach (Unit::withCount('products')->whereIn('id', $ids)->get() as $unit) {
            if ($unit->products_count > 0) {
                $skipped++;
                continue;
            }
            $unit->delete();
            $deleted++;
        }

        if ($deleted === 0) {
            return back()->with('error', 'Satuan yang dipilih masih digunakan oleh produk sehingga tidak dapat dihapus.');
        }

        $msg = "{$deleted} satuan berhasil dihapus.";
        if ($skipped > 0) {
            $msg .= " ({$skipped} dilewati karena masih digunakan produk.)";
        }

        return redirect()->route('units.index')->with('success', $msg);
    }

    // validasi input satuan
    private function validateUnit(Request $request, ?Unit $unit = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'code' => ['required', 'string', 'max:10', 'alpha_dash', Rule::unique('satuan', 'kode')->ignore($unit?->id)],
        ], [
            'name.required' => 'Nama satuan wajib diisi.',
            'code.required' => 'Kode / Simbol satuan wajib diisi.',
            'code.alpha_dash' => 'Kode satuan hanya boleh berisi huruf, angka, strip, dan garis bawah.',
            'code.unique' => 'Kode satuan sudah digunakan.',
        ]);
    }
}
