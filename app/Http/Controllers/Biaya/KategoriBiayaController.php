<?php

namespace App\Http\Controllers\Biaya;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriBiayaController extends Controller
{
    public function index(): View
    {
        $categories = ExpenseCategory::withCount('expenses')->orderBy('nama')->get();

        return view('dashboards.Biaya.KategoriBiaya', compact('categories'));
    }

    public function create(): View
    {
        return view('dashboards.Biaya.KategoriBiayaTambah');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:kategori_biaya,nama'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        ExpenseCategory::create([
            'nama' => $validated['name'],
            'deskripsi' => $validated['description'] ?? null,
            'aktif' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('expense-categories.index')->with('success', 'Kategori biaya berhasil ditambahkan.');
    }

    public function edit(ExpenseCategory $expenseCategory): View
    {
        return view('dashboards.Biaya.KategoriBiayaEdit', compact('expenseCategory'));
    }

    public function update(Request $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('kategori_biaya', 'nama')->ignore($expenseCategory->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $expenseCategory->update([
            'nama' => $validated['name'],
            'deskripsi' => $validated['description'] ?? null,
            'aktif' => $request->boolean('is_active'),
        ]);

        return redirect()->route('expense-categories.index')->with('success', 'Kategori biaya berhasil diperbarui.');
    }

    public function destroy(ExpenseCategory $expenseCategory): RedirectResponse
    {
        if ($expenseCategory->expenses()->exists()) {
            return redirect()->route('expense-categories.index')
                ->with('error', 'Kategori biaya tidak dapat dihapus karena masih memiliki data pengeluaran.');
        }

        $expenseCategory->delete();

        return redirect()->route('expense-categories.index')->with('success', 'Kategori biaya berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['uuid'],
        ]);

        $deletable = ExpenseCategory::whereIn('id', $validated['ids'])
            ->whereDoesntHave('expenses')
            ->get();

        $skippedCount = count($validated['ids']) - $deletable->count();

        foreach ($deletable as $category) {
            $category->delete();
        }

        if ($skippedCount > 0) {
            return redirect()->route('expense-categories.index')
                ->with('success', "{$deletable->count()} kategori biaya dihapus, {$skippedCount} kategori masih digunakan.");
        }

        return redirect()->route('expense-categories.index')
            ->with('success', "{$deletable->count()} kategori biaya berhasil dihapus.");
    }
}

