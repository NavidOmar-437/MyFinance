@extends('layouts.app')
@section('title','Reports — MyFinance')
@section('content')
<div class="page-header mb-6"><p class="text-gray-400 text-sm">Reports & Export Center</p><h1 class="text-2xl font-bold">Financial Reports</h1></div>
<form method="GET" action="{{ route('reports.index') }}" class="glass card crud-form grid md:grid-cols-4 gap-3 mb-5">
<div><label class="text-xs text-gray-400" for="report-start">Start date</label><input class="input mt-1" id="report-start" type="date" name="start" value="{{ request('start') }}"></div>
<div><label class="text-xs text-gray-400" for="report-end">End date</label><input class="input mt-1" id="report-end" type="date" name="end" value="{{ request('end') }}"></div>
<div><label class="text-xs text-gray-400" for="report-type">Type</label><select class="select mt-1" id="report-type" name="type"><option value="">All types</option>@foreach(['income','expense','transfer','savings'] as $type)<option value="{{ $type }}" @selected(request('type')===$type)>{{ ucfirst($type) }}</option>@endforeach</select></div>
<button class="btn btn-primary self-end">Apply filters</button>
</form>
<div class="grid md:grid-cols-4 gap-4 mb-5">@foreach([['Income',$summary['income'],'text-green-400'],['Expenses',$summary['expenses'],'text-red-400'],['Savings',$summary['savings'],'text-violet-300'],['Transactions',$summary['count'],'text-white']] as $item)<div class="glass card"><p class="text-xs text-gray-400">{{ $item[0] }}</p><p class="stat-value mt-2 {{ $item[2] }}">{{ $item[0]==='Transactions'?$item[1]:'Rp '.number_format($item[1],0,',','.') }}</p></div>@endforeach</div>
<div class="flex gap-3 mb-5"><a class="btn btn-ghost" href="{{ route('reports.pdf',request()->query()) }}"><i data-lucide="file-down" width="17"></i>Download PDF</a><a class="btn btn-primary" href="{{ route('reports.xlsx',request()->query()) }}"><i data-lucide="sheet" width="17"></i>Download XLSX</a></div>
<div class="glass card table-wrap"><table class="table"><thead><tr><th>Date</th><th>Name</th><th>Type</th><th>Category</th><th>Account</th><th>Amount</th></tr></thead><tbody>@forelse($transactions as $transaction)<tr><td>{{ $transaction->transaction_date->format('d/m/Y') }}</td><td>{{ $transaction->name }}</td><td>{{ ucfirst($transaction->type) }}</td><td>{{ $transaction->category->name??'-' }}</td><td>{{ $transaction->account->name??'-' }}</td><td>Rp {{ number_format($transaction->amount,0,',','.') }}</td></tr>@empty<tr><td colspan="6" class="text-center text-gray-500 py-8">Tidak ada transaksi untuk filter ini.</td></tr>@endforelse</tbody></table></div>
@endsection
