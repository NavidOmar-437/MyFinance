<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BudgetSpendingTest extends TestCase
{
    public function test_budget_index_calculates_each_budget_in_one_aggregate_query(): void
    {
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Budget performance tests require the migrated MySQL database.');
        }

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => 'Budget Test',
                'email' => 'budget-' . uniqid() . '@example.test',
                'password' => 'ValidPassword123!',
            ]);
            $account = Account::create([
                'user_id' => $user->id,
                'name' => 'Budget Wallet',
                'type' => 'cash',
                'currency' => 'IDR',
                'opening_balance' => '1000.00',
                'balance' => '1000.00',
            ]);
            $food = Category::create(['user_id' => $user->id, 'name' => 'Food', 'type' => 'expense']);
            $travel = Category::create(['user_id' => $user->id, 'name' => 'Travel', 'type' => 'expense']);
            $start = now()->startOfMonth();
            $end = now()->endOfMonth();
            foreach ([
                ['name' => 'Food budget', 'amount' => '500.00', 'category_id' => $food->id],
                ['name' => 'Travel budget', 'amount' => '300.00', 'category_id' => $travel->id],
                ['name' => 'Overall budget', 'amount' => '1000.00', 'category_id' => null],
            ] as $budget) {
                Budget::create([
                    ...$budget,
                    'user_id' => $user->id,
                    'period' => 'monthly',
                    'start_date' => $start->toDateString(),
                    'end_date' => $end->toDateString(),
                    'is_active' => true,
                ]);
            }

            foreach ([
                ['category_id' => $food->id, 'amount' => '100.00', 'date' => now()->toDateString()],
                ['category_id' => $travel->id, 'amount' => '50.00', 'date' => now()->toDateString()],
                ['category_id' => $food->id, 'amount' => '400.00', 'date' => $start->copy()->subDay()->toDateString()],
                ['category_id' => $food->id, 'amount' => '300.00', 'date' => now()->toDateString(), 'deleted' => true],
            ] as $expense) {
                $transaction = Transaction::create([
                    'user_id' => $user->id,
                    'account_id' => $account->id,
                    'category_id' => $expense['category_id'],
                    'name' => 'Budget expense',
                    'type' => 'expense',
                    'amount' => $expense['amount'],
                    'transaction_date' => $expense['date'],
                ]);
                if ($expense['deleted'] ?? false) {
                    $transaction->delete();
                }
            }

            $aggregateQueries = 0;
            DB::listen(function ($query) use (&$aggregateQueries) {
                $sql = strtolower($query->sql);
                if (str_contains($sql, 'left join `transactions`')) {
                    $aggregateQueries++;
                }
            });

            $this->actingAs($user)
                ->get(route('budgets.index'))
                ->assertOk()
                ->assertSee('Rp 100 digunakan')
                ->assertSee('Rp 50 digunakan')
                ->assertSee('Rp 150 digunakan');

            $this->assertSame(1, $aggregateQueries);
        } finally {
            DB::rollBack();
        }
    }
}
