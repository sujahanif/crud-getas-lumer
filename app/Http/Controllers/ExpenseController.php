<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    // 1. Daftar Pengeluaran
    public function index()
    {
        // Urutkan dari tanggal terbaru
        $expenses = Expense::orderBy('date', 'desc')->get();
        return view('admin.expenses.index', compact('expenses'));
    }

    // 2. Form Tambah
    public function create()
    {
        return view('admin.expenses.create');
    }

    // 3. Simpan Database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

        Expense::create($request->all());

        return redirect()->route('admin.expenses.index')->with('success', 'Pengeluaran berhasil dicatat!');
    }

    // 4. Hapus
    public function destroy($id)
    {
        Expense::findOrFail($id)->delete();
        return redirect()->route('admin.expenses.index')->with('success', 'Data dihapus!');
    }

    // ... fungsi store & destroy sebelumnya ...

    // 5. Tampilkan Form Edit
    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        return view('admin.expenses.edit', compact('expense'));
    }

    // 6. Proses Update Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

        $expense = Expense::findOrFail($id);
        $expense->update($request->all());

        return redirect()->route('admin.expenses.index')->with('success', 'Pengeluaran berhasil diperbarui!');
    }
}