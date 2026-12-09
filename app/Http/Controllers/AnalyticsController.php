<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $dates = $request->validate([
            'start' => ['nullable', 'date'],
            'end' => ['nullable', 'date', 'after_or_equal:start'],
        ]);
        $end = Carbon::parse($dates['end'] ?? now()->format('Y-m-d'))->endOfDay();
        $start = Carbon::parse($dates['start'] ?? now()->startOfMonth()->format('Y-m-d'))->startOfDay();
        if ($start->diffInDays($end) > 366) {
            return back()->withErrors(['start' => 'Rentang analytics maksimal 366 hari.'])->withInput();
        }
        $query = Transaction::with('category')
            ->where('user_id', $request->user()->id)
            ->whereBetween('transaction_date', [$start, $end]);

        $transactions = $query->get();
        $income = (float) $transactions->where('type', 'income')->sum('amount');
        $expense = (float) $transactions->where('type', 'expense')->sum('amount');
        $savings = (float) $transactions->where('type', 'savings')->sum('amount');

        $expenseByCategory = $transactions->where('type', 'expense')
            ->groupBy(fn ($transaction) => $transaction->category->name ?? 'Tanpa kategori')
            ->map(fn ($items) => (float) $items->sum('amount'));

        $transactionsByDate = $transactions->groupBy(
            fn ($transaction) => $transaction->transaction_date->toDateString(),
        );
        $daily = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $day = $transactionsByDate->get($cursor->toDateString(), collect());
            $daily[] = [
                'label' => $cursor->format('d/m'),
                'income' => (float) $day->where('type', 'income')->sum('amount'),
                'expense' => (float) $day->where('type', 'expense')->sum('amount'),
                'savings' => (float) $day->where('type', 'savings')->sum('amount'),
            ];
            $cursor->addDay();
        }

        return view('analytics.index', compact('start', 'end', 'income', 'expense', 'savings', 'expenseByCategory', 'daily'));
    }
}
