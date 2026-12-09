<?php

namespace Tests\Feature;

use App\Models\Budget;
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
            Budget::create([
                'user_id' => $user->id,
                'name' => 'Monthly budget',
                'amount' => '1000.00',
                'period' => 'monthly',
                'start_date' => $today->copy()->startOfMonth()->toDateString(),
                'end_date' => $today->copy()->endOfMonth()->toDateString(),
                'is_active' => true,
            ]);

            $this->actingAs($user)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertSee('Rp 1.000');
        } finally {
            DB::rollBack();
        }
    }
}
