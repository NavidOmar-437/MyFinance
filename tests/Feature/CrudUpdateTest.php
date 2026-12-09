<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Bill;
use App\Models\Debt;
use App\Models\Liability;
use App\Models\NetWorthSnapshot;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CrudUpdateTest extends TestCase
{
    public function test_financial_records_can_be_updated_without_changing_debt_history(): void
    {
        $this->withIsolatedMySql(function () {
            $user = User::create([
                'name' => 'CRUD Update Test',
                'email' => 'crud-update-' . uniqid() . '@example.test',
                'password' => 'ValidPassword123!',
            ]);
            $asset = Asset::create([
                'user_id' => $user->id,
                'name' => 'Savings',
                'type' => 'bank',
                'value' => '100.00',
            ]);
            $liability = Liability::create([
                'user_id' => $user->id,
                'name' => 'Card',
                'type' => 'credit_card',
                'value' => '20.00',
            ]);
            $debt = Debt::create([
                'user_id' => $user->id,
                'name' => 'Loan',
                'principal_amount' => '500.00',
                'remaining_amount' => '125.00',
                'interest_rate' => '1.000',
                'minimum_payment' => '25.00',
            ]);
            $bill = Bill::create([
                'user_id' => $user->id,
                'name' => 'Internet',
                'amount' => '40.00',
                'due_date' => now()->toDateString(),
                'status' => 'unpaid',
                'category' => 'Utilities',
            ]);

            $this->actingAs($user)->get(route('assets.index'))->assertOk();
            $this->actingAs($user)->get(route('debts-bills.index'))->assertOk();

            $this->actingAs($user)->patch(route('assets.update', $asset), [
                'name' => 'Emergency fund',
                'type' => 'bank',
                'value' => '150.00',
                'valued_at' => now()->toDateString(),
            ])->assertRedirect();
            $this->actingAs($user)->patch(route('liabilities.update', $liability), [
                'name' => 'Credit card',
                'type' => 'credit_card',
                'value' => '30.00',
                'valued_at' => now()->toDateString(),
            ])->assertRedirect();
            $snapshot = NetWorthSnapshot::where('user_id', $user->id)->firstOrFail();
            $this->assertSame('150.00', $snapshot->total_assets);
            $this->assertSame('30.00', $snapshot->total_liabilities);
            $this->assertSame('120.00', $snapshot->net_worth);

            $this->actingAs($user)->patch(route('debts.update', $debt), [
                'name' => 'Updated loan name',
                'interest_rate' => '1.500',
                'minimum_payment' => '35.00',
                'due_date' => now()->addMonth()->toDateString(),
            ])->assertRedirect();
            $this->assertSame('500.00', $debt->fresh()->principal_amount);
            $this->assertSame('125.00', $debt->fresh()->remaining_amount);

            $this->actingAs($user)->patch(route('bills.update', $bill), [
                'status' => 'paid',
            ])->assertRedirect();
            $this->assertSame('paid', $bill->fresh()->status);
            $this->actingAs($user)->patch(route('bills.update', $bill), [
                'name' => 'Updated internet bill',
                'amount' => '45.50',
                'due_date' => now()->addDays(10)->toDateString(),
                'category' => 'Home',
                'status' => 'unpaid',
            ])->assertRedirect();
            $this->assertSame('Updated internet bill', $bill->fresh()->name);
            $this->assertSame('45.50', $bill->fresh()->amount);
            $this->assertSame('unpaid', $bill->fresh()->status);
        });
    }

    public function test_users_cannot_update_another_users_financial_records(): void
    {
        $this->withIsolatedMySql(function () {
            $owner = User::create([
                'name' => 'Record Owner',
                'email' => 'record-owner-' . uniqid() . '@example.test',
                'password' => 'ValidPassword123!',
            ]);
            $other = User::create([
                'name' => 'Other User',
                'email' => 'record-other-' . uniqid() . '@example.test',
                'password' => 'ValidPassword123!',
            ]);
            $asset = Asset::create([
                'user_id' => $owner->id,
                'name' => 'Private asset',
                'type' => 'cash',
                'value' => '100.00',
            ]);
            $liability = Liability::create([
                'user_id' => $owner->id,
                'name' => 'Private liability',
                'type' => 'loan',
                'value' => '50.00',
            ]);
            $debt = Debt::create([
                'user_id' => $owner->id,
                'name' => 'Private debt',
                'principal_amount' => '100.00',
                'remaining_amount' => '100.00',
            ]);
            $bill = Bill::create([
                'user_id' => $owner->id,
                'name' => 'Private bill',
                'amount' => '10.00',
                'due_date' => now()->toDateString(),
                'status' => 'unpaid',
            ]);

            $this->actingAs($other)->patch(route('assets.update', $asset), [
                'name' => 'Changed',
                'type' => 'cash',
                'value' => '1.00',
            ])->assertForbidden();
            $this->actingAs($other)->patch(route('liabilities.update', $liability), [
                'name' => 'Changed',
                'type' => 'loan',
                'value' => '1.00',
            ])->assertForbidden();
            $this->actingAs($other)->patch(route('debts.update', $debt), [
                'name' => 'Changed',
            ])->assertForbidden();
            $this->actingAs($other)->patch(route('bills.update', $bill), [
                'status' => 'paid',
            ])->assertForbidden();

            $this->assertSame('Private asset', $asset->fresh()->name);
            $this->assertSame('100.00', $asset->fresh()->value);
            $this->assertSame('Private liability', $liability->fresh()->name);
            $this->assertSame('Private debt', $debt->fresh()->name);
            $this->assertSame('unpaid', $bill->fresh()->status);
        });
    }

    private function withIsolatedMySql(callable $test): void
    {
        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('CRUD update integration tests require the migrated MySQL database.');
        }

        DB::beginTransaction();
        try {
            $test();
        } finally {
            DB::rollBack();
        }
    }
}
