<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Budget;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use Carbon\Carbon;
use Brick\Math\BigDecimal;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $transactions = Transaction::query()
            ->where('user_id', $user->id)
            ->whereBetween('transaction_date', [$start, $end])
            ->get();

        $income = (float) $transactions->where('type', 'income')->sum('amount');
        $expenses = (float) $transactions->where('type', 'expense')->sum('amount');
        $savings = (float) $transactions->where('type', 'savings')->sum('amount');
        $balance = (float) Account::where('user_id', $user->id)->sum('balance');
        $activeBudgets = Budget::where('user_id', $user->id)
            ->where('is_active', true)
            ->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start)
            ->get();
        $remainingBudget = BigDecimal::of('0.00');
        foreach ($activeBudgets as $budget) {
            $periodStart = max($budget->start_date->toDateString(), $start->toDateString());
            $periodEnd = min($budget->end_date->toDateString(), $end->toDateString());
            $spent = Transaction::where('user_id', $user->id)
                ->where('type', 'expense')
                ->whereBetween('transaction_date', [$periodStart, $periodEnd])
                ->when($budget->category_id, fn ($query) => $query->where('category_id', $budget->category_id))
                ->sum('amount');
            $remaining = BigDecimal::of($budget->amount)->minus((string) $spent);
            if ($remaining->isNegative()) {
                $remaining = BigDecimal::of('0.00');
            }
            $remainingBudget = $remainingBudget->plus($remaining);
        }

        $cashFlow = [];
        for ($day = 1; $day <= $end->day; $day++) {
            $date = $start->copy()->day($day);
            $dayTransactions = $transactions->filter(fn ($item) => $item->transaction_date->isSameDay($date));
            $cashFlow[] = [
                'label' => $date->format('d'),
                'income' => (float) $dayTransactions->where('type', 'income')->sum('amount'),
                'expense' => (float) $dayTransactions->where('type', 'expense')->sum('amount'),
            ];
        }

        return view('dashboard', [
            'totalBalance' => $balance,
            'totalIncome' => $income,
            'totalExpenses' => $expenses,
            'totalSavings' => $savings,
            'remainingBudget' => (float) (string) $remainingBudget,
            'cashFlow' => $cashFlow,
            'savingRate' => $income > 0 ? round(($savings / $income) * 100, 1) : 0,
            'recentTransactions' => Transaction::where('user_id', $user->id)->latest('transaction_date')->latest('id')->limit(8)->get(),
            'budgets' => $activeBudgets,
            'savingGoals' => SavingsGoal::where('user_id', $user->id)->where('is_completed', false)->get(),
        ]);
    }
}
