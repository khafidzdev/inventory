<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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

