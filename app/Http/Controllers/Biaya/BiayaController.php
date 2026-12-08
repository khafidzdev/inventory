<?php

namespace App\Http\Controllers\Biaya;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BiayaController extends Controller
{
    public function index(): View
    {
        $expenses = Expense::with(['category', 'user'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboards.Biaya.Biaya', compact('expenses'));
    }

    public function create(): View
    {
        $categories = ExpenseCategory::where('aktif', true)->orderBy('nama')->get();

        return view('dashboards.Biaya.BiayaTambah', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'category_id' => ['required', 'exists:kategori_biaya,id'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'expense_for' => ['required', 'string', 'max:200'],
            'amount' => ['required', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        Expense::create([
            'tanggal' => $validated['date'],
            'kategori_biaya_id' => $validated['category_id'],
            'nomor_referensi' => $validated['reference_no'] ?? null,
            'biaya_untuk' => $validated['expense_for'],
            'jumlah' => $validated['amount'],
            'catatan' => $validated['note'] ?? null,
            'pengguna_id' => $request->user()?->id,
        ]);

        return redirect()->route('expenses.index')->with('success', 'Data biaya operasional berhasil ditambahkan.');
    }

    public function edit(Expense $expense): View
    {
        $categories = ExpenseCategory::orderBy('nama')->get();

        return view('dashboards.Biaya.BiayaEdit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'category_id' => ['required', 'exists:kategori_biaya,id'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'expense_for' => ['required', 'string', 'max:200'],
            'amount' => ['required', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $expense->update([
            'tanggal' => $validated['date'],
            'kategori_biaya_id' => $validated['category_id'],
            'nomor_referensi' => $validated['reference_no'] ?? null,
            'biaya_untuk' => $validated['expense_for'],
            'jumlah' => $validated['amount'],
            'catatan' => $validated['note'] ?? null,
        ]);

        return redirect()->route('expenses.index')->with('success', 'Data biaya operasional berhasil diperbarui.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Data biaya operasional berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['uuid'],
        ]);

        $deletedCount = Expense::whereIn('id', $validated['ids'])->delete();

        return redirect()->route('expenses.index')
            ->with('success', "{$deletedCount} data biaya operasional berhasil dihapus.");
    }
}

