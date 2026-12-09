<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_dashboard_renders_remaining_budget_from_decimal_calculation(): void
    {
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Dashboard integration tests require the migrated MySQL database.');
        }

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => 'Dashboard Test',
                'email' => 'dashboard-' . uniqid() . '@example.test',
                'password' => 'ValidPassword123!',
            ]);
            $today = now();
            $account = Account::create([
                'user_id' => $user->id,
                'name' => 'Dashboard Wallet',
                'type' => 'cash',
                'currency' => 'IDR',
                'opening_balance' => '1000.00',
                'balance' => '1000.00',
            ]);
            Budget::create([
                'user_id' => $user->id,
                'name' => 'Monthly budget',
                'amount' => '1000.00',
                'period' => 'monthly',
                'start_date' => $today->copy()->subMonthNoOverflow()->startOfMonth()->toDateString(),
                'end_date' => $today->copy()->addMonthNoOverflow()->endOfMonth()->toDateString(),
                'is_active' => true,
            ]);
            Transaction::create([
                'user_id' => $user->id,
                'account_id' => $account->id,
                'name' => 'Previous month expense',
                'type' => 'expense',
                'amount' => '200.00',
                'transaction_date' => $today->copy()->subMonthNoOverflow()->startOfMonth()->toDateString(),
            ]);
            Transaction::create([
                'user_id' => $user->id,
                'account_id' => $account->id,
                'name' => 'Today income',
                'type' => 'income',
                'amount' => '125.00',
                'transaction_date' => $today->toDateString(),
            ]);

            $response = $this->actingAs($user)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertSee('Rp 1.000');

            $cashFlow = $response->viewData('cashFlow');
            $this->assertSame(125.0, $cashFlow[(int) $today->day - 1]['income']);
        } finally {
            DB::rollBack();
        }
    }
}
