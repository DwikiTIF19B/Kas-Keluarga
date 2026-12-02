<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', Carbon::now()->month);
        $year  = $request->input('year', Carbon::now()->year);

        // 1. Ringkasan Bulan Terpilih
        $monthlyIncome = Transaction::where('type', 'income')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->sum('amount');

        $monthlyExpense = Transaction::where('type', 'expense')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->sum('amount');

        $netBalance = $monthlyIncome - $monthlyExpense;
        $savingRate = $monthlyIncome > 0 ? round((($monthlyIncome - $monthlyExpense) / $monthlyIncome) * 100, 1) : 0;

        // 2. Data Grafik Cashflow 6 Bulan Terakhir
        $chartLabels = [];
        $incomeSeries = [];
        $expenseSeries = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::create($year, $month, 1)->subMonths($i);
            $chartLabels[] = $date->format('M Y');

            $incomeSeries[] = (float) Transaction::where('type', 'income')
                ->whereMonth('transaction_date', $date->month)
                ->whereYear('transaction_date', $date->year)
                ->sum('amount');

            $expenseSeries[] = (float) Transaction::where('type', 'expense')
                ->whereMonth('transaction_date', $date->month)
                ->whereYear('transaction_date', $date->year)
                ->sum('amount');
        }

        // 3. Progres Budget per Kategori Pengeluaran
        $budgetCategories = Category::where('type', 'expense')
            ->where('monthly_budget', '>', 0)
            ->get()
            ->map(function ($cat) use ($month, $year) {
                $spent = Transaction::where('category_id', $cat->id)
                    ->whereMonth('transaction_date', $month)
                    ->whereYear('transaction_date', $year)
                    ->sum('amount');

                $cat->spent = $spent;
                $cat->percentage = min(100, round(($spent / $cat->monthly_budget) * 100, 1));
                return $cat;
            });

        // 4. Riwayat Transaksi Terbaru
        $transactions = Transaction::with('category')
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->orderBy('transaction_date', 'desc')
            ->limit(15)
            ->get();

        $allCategories = Category::all();

        return view('dashboard', compact(
            'month',
            'year',
            'monthlyIncome',
            'monthlyExpense',
            'netBalance',
            'savingRate',
            'chartLabels',
            'incomeSeries',
            'expenseSeries',
            'budgetCategories',
            'transactions',
            'allCategories'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_name'   => 'required|in:Dwiki,Lidya',
            'type'        => 'required|in:expense,income',
            'category_id' => 'required|exists:categories,id',
            'amount'      => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
        ]);

        Transaction::create([
            'user_name'        => $request->user_name,
            'type'             => $request->type,
            'category_id'      => $request->category_id,
            'amount'           => $request->amount,
            'description'      => $request->description,
            'transaction_date' => Carbon::now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        Transaction::findOrFail($id)->delete();
        return redirect()->route('dashboard')->with('success', 'Transaksi dihapus.');
    }
}
