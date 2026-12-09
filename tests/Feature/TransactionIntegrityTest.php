<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Debt;
use App\Models\DebtPayment;
use App\Models\SavingsContribution;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TransactionIntegrityTest extends TestCase
{
    public function test_transfer_requires_a_user_owned_destination_account(): void
    {
        $this->withIsolatedMySql(function () {
            $owner=User::create(['name'=>'Transfer Test','email'=>'transfer-'.uniqid().'@example.test','password'=>'ValidPassword123!']);
            $other=User::create(['name'=>'Other Test','email'=>'other-'.uniqid().'@example.test','password'=>'ValidPassword123!']);
            $source=Account::create(['user_id'=>$owner->id,'name'=>'Source','type'=>'cash','currency'=>'IDR','opening_balance'=>'1000.00','balance'=>'1000.00']);
            $foreign=Account::create(['user_id'=>$other->id,'name'=>'Foreign','type'=>'cash','currency'=>'IDR','opening_balance'=>'1000.00','balance'=>'1000.00']);

            $base=['name'=>'Transfer test','type'=>'transfer','amount'=>'100.00','account_id'=>$source->id,'transaction_date'=>now()->toDateString()];
            $this->actingAs($owner)->post(route('transactions.store'),$base)->assertSessionHasErrors('transfer_account_id');
            $this->post(route('transactions.store'),$base+['transfer_account_id'=>$foreign->id])->assertSessionHasErrors('transfer_account_id');
            $this->assertSame(0,Transaction::where('user_id',$owner->id)->count());
        });
    }

    public function test_expense_updates_and_deletion_restores_account_balance(): void
    {
        $this->withIsolatedMySql(function () {
            $user=User::create(['name'=>'Balance Test','email'=>'balance-'.uniqid().'@example.test','password'=>'ValidPassword123!']);
            $account=Account::create(['user_id'=>$user->id,'name'=>'Wallet','type'=>'cash','currency'=>'IDR','opening_balance'=>'1000.00','balance'=>'1000.00']);
            $category=\App\Models\Category::create(['name'=>'Food','type'=>'expense','user_id'=>null]);
            $payload=['name'=>'Lunch','type'=>'expense','amount'=>'125.25','account_id'=>$account->id,'category_id'=>$category->id,'transaction_date'=>now()->toDateString()];

            $this->actingAs($user)->post(route('transactions.store'),$payload)->assertRedirect(route('transactions.index'));
            $transaction=Transaction::where('user_id',$user->id)->firstOrFail();
            $this->assertSame('874.75',$account->fresh()->balance);

            $this->delete(route('transactions.destroy',$transaction))->assertRedirect();
            $this->assertSame('1000.00',$account->fresh()->balance);
        });
    }

    public function test_savings_withdrawal_cannot_exceed_goal_balance(): void
    {
        $this->withIsolatedMySql(function () {
            $user=User::create(['name'=>'Savings Test','email'=>'savings-'.uniqid().'@example.test','password'=>'ValidPassword123!']);
            UserSetting::create(['user_id'=>$user->id]);
            $goal=SavingsGoal::create(['user_id'=>$user->id,'name'=>'Emergency','category'=>'emergency','target_amount'=>'1000.00','current_amount'=>'250.00']);

            $this->actingAs($user)->post(route('saving-goals.contribute',$goal),[
                'amount'=>'250.01','type'=>'withdrawal','contribution_date'=>now($user->timezone)->toDateString(),
            ])->assertSessionHasErrors('amount');

            $this->assertSame('250.00',$goal->fresh()->current_amount);
            $this->assertSame(0,SavingsContribution::where('savings_goal_id',$goal->id)->count());
        });
    }

    public function test_debt_payment_cannot_exceed_remaining_amount(): void
    {
        $this->withIsolatedMySql(function () {
            $user=User::create(['name'=>'Debt Test','email'=>'debt-'.uniqid().'@example.test','password'=>'ValidPassword123!']);
            $debt=Debt::create([
                'user_id'=>$user->id,'name'=>'Loan','principal_amount'=>'500.00','remaining_amount'=>'125.00',
                'interest_rate'=>'0.000','minimum_payment'=>'0.00',
            ]);

            $this->actingAs($user)->post(route('debts.pay',$debt),[
                'amount'=>'125.01','payment_date'=>now()->toDateString(),
            ])->assertSessionHasErrors('amount');

            $this->assertSame('125.00',$debt->fresh()->remaining_amount);
            $this->assertSame(0,DebtPayment::where('debt_id',$debt->id)->count());
        });
    }

    public function test_used_account_is_archived_instead_of_deleted(): void
    {
        $this->withIsolatedMySql(function () {
            $user=User::create(['name'=>'Account Test','email'=>'account-'.uniqid().'@example.test','password'=>'ValidPassword123!']);
            $account=Account::create(['user_id'=>$user->id,'name'=>'Used Wallet','type'=>'cash','currency'=>'IDR','opening_balance'=>'1000.00','balance'=>'1000.00']);
            Transaction::create([
                'user_id'=>$user->id,'account_id'=>$account->id,'name'=>'Historical','type'=>'income',
                'amount'=>'100.00','transaction_date'=>now()->toDateString(),
            ]);

            $this->actingAs($user)->delete(route('accounts.destroy',$account))->assertRedirect();
            $this->assertFalse((bool)$account->fresh()->is_active);
            $this->assertNull($account->fresh()->deleted_at);
            $this->assertSame(1,Transaction::where('account_id',$account->id)->count());
        });
    }

    private function withIsolatedMySql(callable $test): void
    {
        if (config('database.default')!=='mysql') {
            $this->markTestSkipped('Transaction integrity tests require the migrated MySQL database.');
        }

        DB::beginTransaction();
        try {
            $test();
        } finally {
            DB::rollBack();
        }
    }

}
