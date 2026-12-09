<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Debt;
use App\Models\DebtPayment;
use Brick\Math\BigDecimal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebtController extends Controller
{
    public function index(Request $request)
    {
        $userId=$request->user()->id;
        $debts=Debt::where('user_id',$userId)->latest()->get();
        $bills=Bill::where('user_id',$userId)->latest('due_date')->get();
        return view('debts.index',compact('debts','bills'));
    }

    public function store(Request $request)
    {
        $data=$request->validate([
            'name'=>['required','string','max:100'],'principal_amount'=>['required','numeric','decimal:0,2','min:0.01'],'interest_rate'=>['nullable','numeric','min:0'],'minimum_payment'=>['nullable','numeric','decimal:0,2','min:0'],'due_date'=>['nullable','date'],
        ]);
        $data['user_id']=$request->user()->id;
        $data['remaining_amount']=$data['principal_amount'];
        Debt::create($data);
        return back()->with('success','Utang berhasil ditambahkan.');
    }

    public function destroy(Request $request, Debt $debt)
    {
        abort_unless($debt->user_id===$request->user()->id,403);
        $debt->delete();
        return back()->with('success','Utang berhasil dihapus.');
    }

    public function update(Request $request, Debt $debt)
    {
        abort_unless($debt->user_id === $request->user()->id, 403);
        $debt->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'interest_rate' => ['nullable', 'numeric', 'min:0'],
            'minimum_payment' => ['nullable', 'numeric', 'decimal:0,2', 'min:0'],
            'due_date' => ['nullable', 'date'],
        ]));
        return back()->with('success', 'Detail utang berhasil diperbarui.');
    }

    public function pay(Request $request,Debt $debt)
    {
        abort_unless($debt->user_id===$request->user()->id,403);
        $data=$request->validate(['amount'=>['required','numeric','decimal:0,2','min:0.01'],'payment_date'=>['required','date']]);
        DB::transaction(function()use($request,$debt,$data){
            $lockedDebt=Debt::whereKey($debt->id)->lockForUpdate()->firstOrFail();
            if((int)$lockedDebt->user_id!==(int)$request->user()->id)abort(403);
            $amount=BigDecimal::of($data['amount'])->toScale(2);
            $remaining=BigDecimal::of($lockedDebt->remaining_amount);
            if($amount->isGreaterThan($remaining)){
                throw \Illuminate\Validation\ValidationException::withMessages(['amount'=>'Pembayaran melebihi sisa utang.']);
            }
            DebtPayment::create(['user_id'=>$request->user()->id,'debt_id'=>$debt->id,'amount'=>$data['amount'],'payment_date'=>$data['payment_date']]);
            $remaining=$remaining->minus($amount);
            $lockedDebt->update(['remaining_amount'=>(string)$remaining,'is_paid'=>$remaining->isZero()]);
        });
        return back()->with('success','Pembayaran utang berhasil dicatat.');
    }

    public function storeBill(Request $request)
    {
        $data=$request->validate(['name'=>['required','string','max:100'],'amount'=>['required','numeric','decimal:0,2','min:0.01'],'due_date'=>['required','date'],'category'=>['nullable','string','max:50'],'status'=>['required','in:unpaid,paid,overdue']]);
        $data['user_id']=$request->user()->id;
        Bill::create($data);
        return back()->with('success','Tagihan berhasil ditambahkan.');
    }

    public function updateBill(Request $request,Bill $bill)
    {
        abort_unless($bill->user_id===$request->user()->id,403);
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'amount' => ['sometimes', 'required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'due_date' => ['sometimes', 'required', 'date'],
            'category' => ['sometimes', 'nullable', 'string', 'max:50'],
            'status' => ['sometimes', 'required', 'in:unpaid,paid,overdue'],
        ]);
        if ($data === []) {
            abort(422, 'Tidak ada perubahan tagihan yang dikirim.');
        }
        $bill->update($data);
        return back()->with('success','Tagihan berhasil diperbarui.');
    }

    public function destroyBill(Request $request,Bill $bill)
    {
        abort_unless($bill->user_id===$request->user()->id,403);
        $bill->delete();
        return back()->with('success','Tagihan berhasil dihapus.');
    }
}
