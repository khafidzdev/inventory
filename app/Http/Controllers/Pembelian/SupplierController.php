<?php

namespace App\Http\Controllers\Pembelian;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupplierController extends Controller
{
    // tampilkan daftar supplier
    public function index(): View
    {
        $suppliers = Supplier::orderBy('kode')->get();

        return view('dashboards.Supplier.Supplier', compact('suppliers'));
    }

    // form tambah supplier
    public function create(): View
    {
        $nextCode = $this->generateNextCode();

        return view('dashboards.Supplier.SupplierTambah', compact('nextCode'));
    }

    // simpan supplier baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSupplier($request);

        Supplier::create([
            'kode' => ! empty($validated['code']) ? strtoupper($validated['code']) : $this->generateNextCode(),
            'nama' => $validated['name'],
            'no_telepon' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'alamat' => $validated['address'] ?? null,
            'aktif' => (bool) $validated['is_active'],
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    // form edit supplier
    public function edit(Supplier $supplier): View
    {
        return view('dashboards.Supplier.SupplierEdit', compact('supplier'));
    }

    // perbarui data supplier
    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $this->validateSupplier($request, $supplier);

        $supplier->update([
            'kode' => strtoupper($validated['code']),
            'nama' => $validated['name'],
            'no_telepon' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'alamat' => $validated['address'] ?? null,
            'aktif' => (bool) $validated['is_active'],
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Data supplier berhasil diperbarui.');
    }

    // hapus supplier
    public function destroy(Supplier $supplier): RedirectResponse
    {
        $supplierName = $supplier->nama;
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', "Supplier {$supplierName} berhasil dihapus.");
    }

    // hapus banyak supplier sekaligus
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string'],
        ])['ids'];

        $count = Supplier::whereIn('id', $ids)->delete();

        return redirect()->route('suppliers.index')->with('success', "{$count} supplier berhasil dihapus.");
    }

    // form impor supplier csv
    public function importForm(): View
    {
        return view('dashboards.Supplier.SupplierImpor');
    }

    // unduh contoh template csv supplier
    public function importTemplate(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['nama', 'kode', 'no_telepon', 'email', 'alamat', 'aktif']);
            fputcsv($out, ['PT Sumber Makmur', '', '081234567890', 'sumber@supplier.com', 'Jl. Merdeka No. 10, Jakarta', '1']);
            fputcsv($out, ['CV Jaya Abadi', 'SP9001', '081298765432', 'jaya@supplier.com', 'Jl. Sudirman No. 25, Bandung', '1']);
            fclose($out);
        }, 'contoh-impor-supplier.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // proses impor supplier dari file csv
    public function importStore(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ], [
            'file.required' => 'File CSV wajib dipilih.',
            'file.mimes' => 'Format file harus CSV (.csv).',
            'file.max' => 'Ukuran file maksimal 5MB.',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = ($firstLine !== false && substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';

        $header = fgetcsv($handle, 0, $delimiter);
        if (! $header) {
            fclose($handle);

            return back()->with('error', 'File CSV kosong.');
        }

        $normalizedHeader = array_map(fn ($h) => strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $header);
        $imported = 0;

        DB::transaction(function () use ($handle, $delimiter, $normalizedHeader, &$imported): void {
            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                    continue;
                }

                $mapped = [];
                foreach ($normalizedHeader as $idx => $col) {
                    $mapped[$col] = isset($row[$idx]) ? trim((string) $row[$idx]) : '';
                }

                $name = $mapped['nama'] ?? ($row[0] ?? '');
                if ($name === '') {
                    continue;
                }

                $rawCode = strtoupper($mapped['kode'] ?? '');
                if ($rawCode !== '' && Supplier::where('kode', $rawCode)->exists()) {
                    continue;
                }

                $activeRaw = $mapped['aktif'] ?? '1';
                $isActive = ! in_array(strtolower($activeRaw), ['0', 'false', 'nonaktif', 'tidak'], true);

                Supplier::create([
                    'kode' => $rawCode !== '' ? $rawCode : $this->generateNextCode(),
                    'nama' => mb_substr($name, 0, 150),
                    'no_telepon' => ($mapped['no_telepon'] ?? '') !== '' ? mb_substr($mapped['no_telepon'], 0, 30) : null,
                    'email' => filter_var($mapped['email'] ?? '', FILTER_VALIDATE_EMAIL) ? $mapped['email'] : null,
                    'alamat' => ($mapped['alamat'] ?? '') !== '' ? mb_substr($mapped['alamat'], 0, 500) : null,
                    'aktif' => $isActive,
                ]);

                $imported++;
            }
        });

        fclose($handle);

        if ($imported === 0) {
            return back()->with('error', 'Tidak ada data supplier valid yang berhasil diimpor. Pastikan kolom "nama" terisi dan kode belum duplikat.');
        }

        return redirect()->route('suppliers.index')->with('success', "{$imported} data supplier berhasil diimpor.");
    }

    // validasi input supplier
    private function validateSupplier(Request $request, ?Supplier $supplier = null): array
    {
        $codeRule = $supplier
            ? ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('supplier', 'kode')->ignore($supplier->id)]
            : ['nullable', 'string', 'max:50', 'alpha_dash', 'unique:supplier,kode'];

        return $request->validate([
            'code' => $codeRule,
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', 'in:0,1'],
        ], [
            'code.required' => 'Kode supplier wajib diisi.',
            'code.alpha_dash' => 'Kode supplier hanya boleh berisi huruf, angka, strip, dan garis bawah.',
            'code.unique' => 'Kode supplier sudah digunakan.',
            'name.required' => 'Nama supplier wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'is_active.required' => 'Status supplier wajib dipilih.',
        ]);
    }

    // generate kode supplier otomatis (SP0001, dst)
    private function generateNextCode(): string
    {
        $latest = Supplier::where('kode', 'like', 'SP%')
            ->orderByRaw('LENGTH(kode) DESC')
            ->orderBy('kode', 'desc')
            ->value('kode');

        $nextNumber = 1;
        if ($latest && preg_match('/^SP(\d+)$/i', $latest, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }

        do {
            $candidate = 'SP' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Supplier::where('kode', $candidate)->exists());

        return $candidate;
    }
}
