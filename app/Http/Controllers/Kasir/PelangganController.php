<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PelangganController extends Controller
{
    // tampilkan daftar pelanggan
    public function index(): View
    {
        $customers = Customer::orderBy('kode')->get();

        return view('dashboards.Pelanggan.Pelanggan', compact('customers'));
    }

    // form tambah pelanggan
    public function create(): View
    {
        $nextCode = $this->generateNextCode();

        return view('dashboards.Pelanggan.PelangganTambah', compact('nextCode'));
    }

    // simpan pelanggan baru
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $this->validateCustomer($request);

        $customer = Customer::create([
            'kode' => ! empty($validated['code']) ? strtoupper($validated['code']) : $this->generateNextCode(),
            'nama' => $validated['name'],
            'no_telepon' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'alamat' => $validated['address'] ?? null,
            'aktif' => (bool) $validated['is_active'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pelanggan berhasil ditambahkan.',
                'customer' => [
                    'id' => $customer->id,
                    'kode' => $customer->kode,
                    'nama' => $customer->nama,
                    'no_telepon' => $customer->no_telepon,
                ],
            ], 201);
        }

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    // form edit pelanggan
    public function edit(Customer $customer): View
    {
        return view('dashboards.Pelanggan.PelangganEdit', compact('customer'));
    }

    // perbarui data pelanggan
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $this->validateCustomer($request, $customer);

        $customer->update([
            'kode' => strtoupper($validated['code']),
            'nama' => $validated['name'],
            'no_telepon' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'alamat' => $validated['address'] ?? null,
            'aktif' => (bool) $validated['is_active'],
        ]);

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    // hapus pelanggan
    public function destroy(Customer $customer): RedirectResponse
    {
        $customerName = $customer->nama;
        $customer->delete();

        return redirect()->route('customers.index')->with('success', "Pelanggan {$customerName} berhasil dihapus.");
    }

    // hapus banyak pelanggan sekaligus
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string'],
        ])['ids'];

        $count = Customer::whereIn('id', $ids)->delete();

        return redirect()->route('customers.index')->with('success', "{$count} pelanggan berhasil dihapus.");
    }

    // form impor pelanggan csv
    public function importForm(): View
    {
        return view('dashboards.Pelanggan.PelangganImpor');
    }

    // unduh contoh template csv pelanggan
    public function importTemplate(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['nama', 'kode', 'no_telepon', 'email', 'alamat', 'aktif']);
            fputcsv($out, ['Budi Santoso', '', '081234567890', 'budi@pelanggan.com', 'Jl. Melati No. 12, Tegal', '1']);
            fputcsv($out, ['Siti Aminah', 'PL9001', '081298765432', 'siti@pelanggan.com', 'Jl. Kenanga No. 5, Slawi', '1']);
            fclose($out);
        }, 'contoh-impor-pelanggan.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // proses impor pelanggan dari file csv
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
                if ($rawCode !== '' && Customer::where('kode', $rawCode)->exists()) {
                    continue;
                }

                $activeRaw = $mapped['aktif'] ?? '1';
                $isActive = ! in_array(strtolower($activeRaw), ['0', 'false', 'nonaktif', 'tidak'], true);

                Customer::create([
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
            return back()->with('error', 'Tidak ada data pelanggan valid yang berhasil diimpor. Pastikan kolom "nama" terisi dan kode belum duplikat.');
        }

        return redirect()->route('customers.index')->with('success', "{$imported} data pelanggan berhasil diimpor.");
    }

    // validasi input pelanggan
    private function validateCustomer(Request $request, ?Customer $customer = null): array
    {
        $codeRule = $customer
            ? ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('pelanggan', 'kode')->ignore($customer->id)]
            : ['nullable', 'string', 'max:50', 'alpha_dash', 'unique:pelanggan,kode'];

        return $request->validate([
            'code' => $codeRule,
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', 'in:0,1'],
        ], [
            'code.required' => 'Kode pelanggan wajib diisi.',
            'code.alpha_dash' => 'Kode pelanggan hanya boleh berisi huruf, angka, strip, dan garis bawah.',
            'code.unique' => 'Kode pelanggan sudah digunakan.',
            'name.required' => 'Nama pelanggan wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'is_active.required' => 'Status pelanggan wajib dipilih.',
        ]);
    }

    // generate kode pelanggan otomatis (PL0001, dst)
    private function generateNextCode(): string
    {
        $latest = Customer::where('kode', 'like', 'PL%')
            ->orderByRaw('LENGTH(kode) DESC')
            ->orderBy('kode', 'desc')
            ->value('kode');

        $nextNumber = 1;
        if ($latest && preg_match('/^PL(\d+)$/i', $latest, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }

        do {
            $candidate = 'PL' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Customer::where('kode', $candidate)->exists());

        return $candidate;
    }
}

