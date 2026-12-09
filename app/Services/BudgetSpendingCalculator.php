<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class BudgetSpendingCalculator
{
    public function totals(
        Collection $budgets,
        int $userId,
        ?string $startDate = null,
        ?string $endDate = null,
    ): array
    {
        if ($budgets->isEmpty()) {
            return [];
        }

        $rows = DB::table('budgets')
            ->leftJoin('transactions', function ($join) use ($startDate, $endDate) {
                $join->on('transactions.user_id', '=', 'budgets.user_id')
                    ->whereNull('transactions.deleted_at')
                    ->where('transactions.type', 'expense')
                    ->whereColumn('transactions.transaction_date', '>=', 'budgets.start_date')
                    ->whereColumn('transactions.transaction_date', '<=', 'budgets.end_date')
                    ->when($startDate, fn ($query) => $query->where('transactions.transaction_date', '>=', $startDate))
                    ->when($endDate, fn ($query) => $query->where('transactions.transaction_date', '<=', $endDate))
                    ->where(function ($query) {
                        $query->whereNull('budgets.category_id')
                            ->orOn('transactions.category_id', '=', 'budgets.category_id');
                    });
            })
            ->where('budgets.user_id', $userId)
            ->whereIn('budgets.id', $budgets->modelKeys())
            ->groupBy('budgets.id')
            ->select('budgets.id')
            ->selectRaw('COALESCE(SUM(transactions.amount), 0) as spent')
            ->get();

        $totals = [];
        foreach ($rows as $row) {
            $totals[(int) $row->id] = (string) $row->spent;
        }

        return $totals;
    }
}
