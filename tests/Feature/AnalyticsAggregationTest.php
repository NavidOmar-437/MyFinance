<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AnalyticsAggregationTest extends TestCase
{
    public function test_daily_chart_totals_are_preserved_for_dates_with_multiple_transactions(): void
    {
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Analytics integration tests require the migrated MySQL database.');
        }

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => 'Analytics Test',
                'email' => 'analytics-' . uniqid() . '@example.test',
                'password' => 'ValidPassword123!',
            ]);
            $account = Account::create([
                'user_id' => $user->id,
                'name' => 'Analytics Wallet',
                'type' => 'cash',
                'currency' => 'IDR',
                'opening_balance' => '1000.00',
                'balance' => '1000.00',
            ]);
            $firstDay = now()->startOfMonth();
            foreach ([
                ['name' => 'Salary', 'type' => 'income', 'amount' => '200.00'],
                ['name' => 'Refund', 'type' => 'income', 'amount' => '25.00'],
                ['name' => 'Groceries', 'type' => 'expense', 'amount' => '50.00'],
            ] as $data) {
                Transaction::create([
                    ...$data,
                    'user_id' => $user->id,
                    'account_id' => $account->id,
                    'transaction_date' => $firstDay->toDateString(),
                ]);
            }

            $response = $this->actingAs($user)
                ->get(route('analytics', [
                    'start' => $firstDay->toDateString(),
                    'end' => $firstDay->copy()->addDays(1)->toDateString(),
                ]))
                ->assertOk();

            $daily = $response->viewData('daily');
            $this->assertCount(2, $daily);
            $this->assertSame(225.0, $daily[0]['income']);
            $this->assertSame(50.0, $daily[0]['expense']);
            $this->assertSame(0.0, $daily[1]['income']);
            $this->assertSame(0.0, $daily[1]['expense']);
        } finally {
            DB::rollBack();
        }
    }
}
