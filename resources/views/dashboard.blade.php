@extends('layouts.app')
@section('title','Dashboard — MyFinance')
@section('content')
<div class="page-header flex items-center justify-between mb-6"><div><p class="text-gray-400 text-sm">Financial overview</p><h1 class="text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}</h1></div><a class="btn btn-primary" href="{{ route('transactions.create') }}"><i data-lucide="plus" width="18"></i>Quick Add</a></div>
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-5">
@foreach([
['Total Balance','Rp '.number_format($totalBalance,0,',','.'),'wallet','#A78BFA'],
['Income','Rp '.number_format($totalIncome,0,',','.'),'arrow-down-left','#22C55E'],
['Expenses','Rp '.number_format($totalExpenses,0,',','.'),'arrow-up-right','#EF4444'],
['Savings','Rp '.number_format($totalSavings,0,',','.'),'piggy-bank','#3B82F6'],
['Remaining Budget','Rp '.number_format($remainingBudget,0,',','.'),'gauge','#F97316'],
] as $stat)<div class="glass card"><div class="flex justify-between"><p class="text-xs text-gray-400">{{ $stat[0] }}</p><i data-lucide="{{ $stat[2] }}" style="color:{{ $stat[3] }}" width="18"></i></div><p class="stat-value mt-3">{{ $stat[1] }}</p></div>@endforeach
</div>
<div class="grid lg:grid-cols-3 gap-5">
<div class="glass card lg:col-span-2"><div class="flex justify-between mb-4"><h2 class="font-bold">Monthly Cash Flow</h2><span class="text-xs text-gray-400">Saving rate {{ $savingRate }}%</span></div><div style="height:300px"><canvas id="cashFlowChart"></canvas></div></div>
<div class="glass card"><h2 class="font-bold mb-4">Saving Goals</h2>@forelse($savingGoals as $goal)<div class="mb-4"><div class="flex justify-between text-sm"><span>{{ $goal->name }}</span><span>{{ round(((float)$goal->current_amount/(float)$goal->target_amount)*100,1) }}%</span></div><div class="h-2 rounded-full bg-white/10 mt-2"><div class="h-2 rounded-full" style="width:{{ min(100,((float)$goal->current_amount/(float)$goal->target_amount)*100) }}%;background:#7C3AED"></div></div></div>@empty<p class="text-sm text-gray-500">Belum ada target tabungan.</p>@endforelse</div>
<div class="glass card lg:col-span-3"><div class="flex justify-between mb-3"><h2 class="font-bold">Recent Transactions</h2><a class="text-sm text-violet-300" href="{{ route('transactions.index') }}">View all</a></div>
<div class="table-wrap"><table class="table"><thead><tr><th>Transaction</th><th>Category</th><th>Account</th><th>Date</th><th>Amount</th></tr></thead><tbody>
@forelse($recentTransactions as $transaction)<tr><td>{{ $transaction->name }}</td><td>{{ $transaction->category->name ?? '-' }}</td><td>{{ $transaction->account->name ?? '-' }}</td><td>{{ $transaction->transaction_date->format('d/m/Y') }}</td><td class="{{ $transaction->type==='income'?'text-green-400':'text-red-400' }}">{{ $transaction->type==='income'?'+':'-' }}Rp {{ number_format($transaction->amount,0,',','.') }}</td></tr>@empty<tr><td colspan="5" class="text-center text-gray-500">Belum ada transaksi.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection
@section('scripts')
<script>
new Chart(document.getElementById('cashFlowChart'),{type:'line',data:{labels:@json(array_column($cashFlow,'label')),datasets:[{label:'Income',data:@json(array_column($cashFlow,'income')),borderColor:'#22C55E',backgroundColor:'rgba(34,197,94,.08)',fill:true,tension:.35},{label:'Expense',data:@json(array_column($cashFlow,'expense')),borderColor:'#EF4444',backgroundColor:'rgba(239,68,68,.08)',fill:true,tension:.35}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{labels:{color:'#A9A5B5'}}},scales:{x:{ticks:{color:'#777'},grid:{color:'rgba(255,255,255,.04)'}},y:{beginAtZero:true,ticks:{color:'#777'},grid:{color:'rgba(255,255,255,.04)'}}}}});
</script>
@endsection
