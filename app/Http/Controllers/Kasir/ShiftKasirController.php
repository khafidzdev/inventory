<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ShiftKasirController extends Controller
{
    // mulai shift kasir
    public function start(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'starting_cash' => ['required', 'numeric', 'min:0'],
        ], [
            'starting_cash.required' => 'Kas awal wajib diisi.',
            'starting_cash.numeric' => 'Kas awal harus berupa angka.',
            'starting_cash.min' => 'Kas awal tidak boleh negatif.',
        ]);

        $user = $request->user();

        $existing = CashierShift::where('pengguna_id', $user->id)
            ->where('status', 'open')
            ->first();

        if ($existing) {
            return redirect()
                ->route('cashier.index')
                ->with('success', 'Shift Anda sudah aktif.');
        }

        CashierShift::create([
            'pengguna_id' => $user->id,
            'kas_awal' => $validated['starting_cash'],
            'waktu_mulai' => now(),
            'status' => 'open',
        ]);

        return redirect()
            ->route('cashier.index')
            ->with('success', 'Shift berhasil dimulai.');
    }

    // akhiri shift kasir
    public function end(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'closing_cash' => ['nullable', 'numeric', 'min:0'],
        ], [
            'closing_cash.numeric' => 'Kas akhir harus berupa angka.',
            'closing_cash.min' => 'Kas akhir tidak boleh negatif.',
        ]);

        $shift = CashierShift::where('pengguna_id', $request->user()->id)
            ->where('status', 'open')
            ->latest('waktu_mulai')
            ->first();

        if (!$shift) {
            return back()->with('error', 'Tidak ada shift aktif.');
        }

        $shift->update([
            'kas_akhir' => $validated['closing_cash'] ?? null,
            'waktu_selesai' => now(),
            'status' => 'closed',
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Shift berhasil diakhiri.');
    }
}
