<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $subscriptions=Subscription::where('user_id',$userId)->latest()->get();
        $monthly=$subscriptions->where('is_active',true)->sum(fn($item)=>(float)$item->amount*($item->period==='yearly'?1/12:($item->period==='weekly'?52/12:1)));
        $yearly=$monthly*12;
        $editing = $request->filled('edit')
            ? Subscription::where('user_id', $userId)->findOrFail($request->integer('edit'))
            : null;
        return view('subscriptions.index',compact('subscriptions','monthly','yearly','editing'));
    }

    public function store(Request $request)
    {
        $data=$request->validate([
            'name'=>['required','string','max:100'],
            'amount'=>['required','numeric','min:0.01'],
            'period'=>['required',Rule::in(['monthly','yearly','weekly'])],
            'next_due_date'=>['nullable','date'],
            'category'=>['nullable','string','max:50'],
        ]);
        $data['user_id']=$request->user()->id;
        Subscription::create($data);
        return back()->with('success','Langganan berhasil ditambahkan.');
    }

    public function update(Request $request, Subscription $subscription)
    {
        abort_unless($subscription->user_id===$request->user()->id,403);
        $subscription->update($request->validate([
            'name'=>['required','string','max:100'],'amount'=>['required','numeric','min:0.01'],'period'=>['required','in:monthly,yearly,weekly'],'next_due_date'=>['nullable','date'],'category'=>['nullable','string','max:50'],'is_active'=>['nullable','boolean'],
        ]));
        return back()->with('success','Langganan berhasil diperbarui.');
    }

    public function destroy(Request $request, Subscription $subscription)
    {
        abort_unless($subscription->user_id===$request->user()->id,403);
        $subscription->delete();
        return back()->with('success','Langganan berhasil dihapus.');
    }
}
