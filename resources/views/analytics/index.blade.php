@extends('layouts.app')
@section('title','Analytics — MyFinance')
@section('content')
<div class="page-header flex items-center justify-between mb-6"><div><p class="text-gray-400 text-sm">Financial Analytics</p><h1 class="text-2xl font-bold">Analytics</h1></div></div>
<form method="GET" class="glass card crud-filter mb-5"><div><label class="text-xs text-gray-400" for="analytics-start">Start</label><input class="input mt-1" id="analytics-start" type="date" name="start" value="{{ $start->format('Y-m-d') }}"></div><div><label class="text-xs text-gray-400" for="analytics-end">End</label><input class="input mt-1" id="analytics-end" type="date" name="end" value="{{ $end->format('Y-m-d') }}"></div><button class="btn btn-primary">Apply</button></form>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
<div class="glass card"><p class="text-xs text-gray-400">Income</p><p class="stat-value text-green-400 mt-2">Rp {{ number_format($income,0,',','.') }}</p></div>
<div class="glass card"><p class="text-xs text-gray-400">Expense</p><p class="stat-value text-red-400 mt-2">Rp {{ number_format($expense,0,',','.') }}</p></div>
<div class="glass card"><p class="text-xs text-gray-400">Savings</p><p class="stat-value text-violet-300 mt-2">Rp {{ number_format($savings,0,',','.') }}</p></div></div>
<div class="grid lg:grid-cols-3 gap-5"><div class="glass card lg:col-span-2"><h2 class="font-bold mb-4">Income vs Expense</h2><canvas id="analyticsChart" height="170"></canvas></div><div class="glass card"><h2 class="font-bold mb-4">Expense by Category</h2><canvas id="categoryChart"></canvas></div></div>
@endsection
@section('scripts')
<script>
new Chart(document.getElementById('analyticsChart'),{type:'line',data:{labels:@json(array_column($daily,'label')),datasets:[{label:'Income',data:@json(array_column($daily,'income')),borderColor:'#22C55E',tension:.35},{label:'Expense',data:@json(array_column($daily,'expense')),borderColor:'#EF4444',tension:.35},{label:'Savings',data:@json(array_column($daily,'savings')),borderColor:'#A78BFA',tension:.35}]},options:{plugins:{legend:{labels:{color:'#A9A5B5'}}},scales:{x:{ticks:{color:'#777'},grid:{color:'rgba(255,255,255,.04)'}},y:{ticks:{color:'#777'},grid:{color:'rgba(255,255,255,.04)'}}}}});
new Chart(document.getElementById('categoryChart'),{type:'doughnut',data:{labels:@json($expenseByCategory->keys()),datasets:[{data:@json($expenseByCategory->values()),backgroundColor:['#7C3AED','#EC4899','#F97316','#3B82F6','#22C55E','#EAB308','#14B8A6']}]},options:{plugins:{legend:{position:'bottom',labels:{color:'#A9A5B5',boxWidth:10}}}});
</script>
@endsection
