<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReportExportTest extends TestCase
{
    public function test_user_can_download_filtered_pdf_and_xlsx_reports(): void
    {
        if (config('database.default')!=='mysql') {
            $this->markTestSkipped('Report export integration tests require the migrated MySQL database.');
        }

        DB::beginTransaction();
        try {
            $user=User::create([
                'name'=>'Report Test',
                'email'=>'report-test-'.uniqid().'@example.test',
                'password'=>'ValidPassword123!',
            ]);
            $account=Account::create([
                'user_id'=>$user->id,
                'name'=>'Test account',
                'type'=>'cash',
                'currency'=>'IDR',
                'opening_balance'=>100000,
                'balance'=>100000,
            ]);
            Transaction::create([
                'user_id'=>$user->id,
                'account_id'=>$account->id,
                'name'=>'Test income',
                'type'=>'income',
                'amount'=>25000,
                'transaction_date'=>now()->toDateString(),
            ]);

            $query=['start'=>now()->toDateString(),'end'=>now()->toDateString()];
            $this->actingAs($user)->get(route('reports.xlsx',$query))->assertDownload('myfinance-report.xlsx');
            $this->actingAs($user)->get(route('reports.pdf',$query))->assertDownload('myfinance-report.pdf');
        } finally {
            DB::rollBack();
        }
    }
}
