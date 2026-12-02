<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Category;
use Carbon\Carbon;

class TransactionController extends Controller
{
    // Simpan Transaksi Baru (dari Bot WA/Telegram atau Web)
    public function store(Request $request)
    {
        $request->validate([
            'user_name'   => 'required|string',
            'type'        => 'required|in:expense,income',
            'amount'      => 'required|numeric|min:1',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $categoryId = $request->category_id ?? $this->autoDetectCategory($request->description, $request->type);

        $transaction = Transaction::create([
            'user_name'        => $request->user_name,
            'category_id'      => $categoryId,
            'type'             => $request->type,
            'amount'           => $request->amount,
            'description'      => $request->description,
            'transaction_date' => Carbon::now(),
        ]);

        // Hitung sisa budget kategori bulan ini jika pengeluaran
        $remainingBudget = null;
        if ($transaction->type === 'expense' && $transaction->category && $transaction->category->monthly_budget > 0) {
            $spentThisMonth = Transaction::where('category_id', $transaction->category_id)
                ->whereMonth('transaction_date', Carbon::now()->month)
                ->whereYear('transaction_date', Carbon::now()->year)
                ->sum('amount');

            $remainingBudget = $transaction->category->monthly_budget - $spentThisMonth;
        }

        return response()->json([
            'status'           => 'success',
            'message'          => 'Transaksi berhasil dicatat!',
            'data'             => $transaction->load('category'),
            'remaining_budget' => $remainingBudget,
        ], 201);
    }

    // Rekap Ringkas Bulan Ini
    public function summary()
    {
        $now = Carbon::now();

        $totalIncome = Transaction::where('type', 'income')
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');

        $totalExpense = Transaction::where('type', 'expense')
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');

        return response()->json([
            'period'        => $now->format('F Y'),
            'total_income'  => (float) $totalIncome,
            'total_expense' => (float) $totalExpense,
            'remaining'     => (float) ($totalIncome - $totalExpense),
        ]);
    }

    // Auto-detect Kategori Berdasarkan Kata Kunci
    private function autoDetectCategory(string $desc, string $type)
    {
        $desc = strtolower($desc);

        if ($type === 'income') {
            return Category::where('type', 'income')->first()?->id;
        }

        if (str_contains($desc, 'pasar') || str_contains($desc, 'sayur') || str_contains($desc, 'beras') || str_contains($desc, 'minyak') || str_contains($desc, 'galon')) {
            return Category::where('name', 'Kebutuhan Dapur')->first()?->id;
        }
        if (str_contains($desc, 'listrik') || str_contains($desc, 'wifi') || str_contains($desc, 'pulsa') || str_contains($desc, 'air') || str_contains($desc, 'token')) {
            return Category::where('name', 'Tagihan & Utilitas')->first()?->id;
        }
        if (str_contains($desc, 'bensin') || str_contains($desc, 'parkir') || str_contains($desc, 'tol') || str_contains($desc, 'servis')) {
            return Category::where('name', 'Transportasi')->first()?->id;
        }
        if (str_contains($desc, 'makan') || str_contains($desc, 'kopi') || str_contains($desc, 'nonton') || str_contains($desc, 'jajan')) {
            return Category::where('name', 'Makan Out & Hiburan')->first()?->id;
        }
        if (str_contains($desc, 'tabung') || str_contains($desc, 'emas') || str_contains($desc, 'invest')) {
            return Category::where('name', 'Tabungan & Investasi')->first()?->id;
        }

        return Category::where('name', 'Lain-lain')->first()?->id;
    }
}
