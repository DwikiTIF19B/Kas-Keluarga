<?php

namespace App\Http\Controllers;

use App\Models\SpouseDebt;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SpouseDebtController extends Controller
{
    public function index()
    {
        $debts = SpouseDebt::orderByRaw("FIELD(status, 'unpaid', 'paid')")
            ->orderBy('debt_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $totalUnpaid = $debts->where('status', 'unpaid')->sum('amount');
        $totalPaid   = $debts->where('status', 'paid')->sum('amount');
        $unpaidCount = $debts->where('status', 'unpaid')->count();

        return view('debts.index', compact(
            'debts',
            'totalUnpaid',
            'totalPaid',
            'unpaidCount'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'amount'    => 'required|numeric|min:1',
            'debt_date' => 'required|date',
            'notes'     => 'nullable|string|max:500',
        ]);

        SpouseDebt::create([
            'title'     => $request->title,
            'amount'    => $request->amount,
            'debt_date' => $request->debt_date,
            'status'    => 'unpaid',
            'notes'     => $request->notes,
        ]);

        return redirect()->route('debts.index')->with('success', 'Catatan hutang ke istri berhasil ditambahkan.');
    }

    public function markAsPaid($id)
    {
        $debt = SpouseDebt::findOrFail($id);
        $debt->update([
            'status'  => $debt->status === 'unpaid' ? 'paid' : 'unpaid',
            'paid_at' => $debt->status === 'unpaid' ? Carbon::now() : null,
        ]);

        $msg = $debt->status === 'paid' ? 'Status diperbarui menjadi Lunas.' : 'Status dikembalikan ke Belum Lunas.';
        return redirect()->route('debts.index')->with('success', $msg);
    }

    public function destroy($id)
    {
        SpouseDebt::findOrFail($id)->delete();
        return redirect()->route('debts.index')->with('success', 'Catatan hutang dihapus.');
    }
}
