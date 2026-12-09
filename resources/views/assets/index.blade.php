@extends('layouts.app')
@section('title','Assets & Net Worth — MyFinance')
@section('content')
<div class="page-header mb-6"><p class="text-gray-400 text-sm">Wealth Tracker</p><h1 class="text-2xl font-bold">Assets & Net Worth</h1></div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5"><div class="glass card"><p class="text-xs text-gray-400">Total Assets</p><p class="stat-value text-green-400 mt-2">Rp {{ number_format((float)(string)$totalAssets,0,',','.') }}</p></div><div class="glass card"><p class="text-xs text-gray-400">Liabilities</p><p class="stat-value text-red-400 mt-2">Rp {{ number_format((float)(string)$totalLiabilities,0,',','.') }}</p></div><div class="glass card"><p class="text-xs text-gray-400">Net Worth</p><p class="stat-value text-violet-300 mt-2">Rp {{ number_format((float)(string)$netWorth,0,',','.') }}</p></div></div>
<div class="grid crud-layout lg:grid-cols-2 gap-5">
<div class="glass card">
<h2 class="font-bold mb-4">Aset</h2>
@forelse($assets as $asset)
<div class="border-b border-white/5 py-3">
    <div class="flex items-center justify-between gap-3"><div><p class="font-semibold">{{ $asset->name }}</p><p class="text-xs text-gray-400">{{ ucfirst($asset->type) }}</p></div><p>Rp {{ number_format($asset->value,0,',','.') }}</p></div>
    <div class="flex flex-wrap gap-4 mt-2">
        <details class="crud-edit"><summary>Edit</summary><form method="POST" action="{{ route('assets.update',$asset) }}" class="crud-form mt-3">@csrf @method('PATCH')
            <div><label class="text-sm" for="asset-name-{{ $asset->id }}">Nama aset</label><input class="input mt-2" id="asset-name-{{ $asset->id }}" name="name" value="{{ $asset->name }}" required></div>
            <div><label class="text-sm" for="asset-type-{{ $asset->id }}">Jenis</label><select class="select mt-2" id="asset-type-{{ $asset->id }}" name="type">@foreach(['cash'=>'Cash','bank'=>'Bank Account','ewallet'=>'E-Wallet','stock'=>'Stocks','gold'=>'Gold','property'=>'Property','other'=>'Other'] as $type=>$label)<option value="{{ $type }}" @selected($asset->type===$type)>{{ $label }}</option>@endforeach</select></div>
            <div><label class="text-sm" for="asset-value-{{ $asset->id }}">Nilai</label><input class="input mt-2" id="asset-value-{{ $asset->id }}" type="number" step="0.01" name="value" value="{{ $asset->value }}" required></div>
            <div><label class="text-sm" for="asset-date-{{ $asset->id }}">Tanggal nilai</label><input class="input mt-2" id="asset-date-{{ $asset->id }}" type="date" name="valued_at" value="{{ $asset->valued_at?->format('Y-m-d') }}"></div>
            <button class="btn btn-primary">Perbarui Aset</button>
        </form></details>
        <form method="POST" action="{{ route('assets.destroy',$asset) }}" onsubmit="return confirm('Hapus aset ini?')">@csrf @method('DELETE')<button class="text-red-400 text-sm">Hapus</button></form>
    </div>
</div>
@empty<p class="text-gray-500">Belum ada aset.</p>@endforelse
<form method="POST" action="{{ route('assets.store') }}" class="crud-inline-form grid md:grid-cols-2 gap-3 mt-5">@csrf<input class="input" name="name" placeholder="Nama aset" required><select class="select" name="type"><option value="cash">Cash</option><option value="bank">Bank Account</option><option value="ewallet">E-Wallet</option><option value="stock">Stocks</option><option value="gold">Gold</option><option value="property">Property</option><option value="other">Other</option></select><input class="input" type="number" step="0.01" name="value" placeholder="Nilai aset" required><input class="input" type="date" name="valued_at" value="{{ now()->format('Y-m-d') }}"><button class="btn btn-primary md:col-span-2">Tambah Aset</button></form>
</div>
<div class="glass card">
<h2 class="font-bold mb-4">Liabilitas</h2>
@forelse($liabilities as $liability)
<div class="border-b border-white/5 py-3">
    <div class="flex items-center justify-between gap-3"><div><p class="font-semibold">{{ $liability->name }}</p><p class="text-xs text-gray-400">{{ ucfirst($liability->type) }}</p></div><p>Rp {{ number_format($liability->value,0,',','.') }}</p></div>
    <div class="flex flex-wrap gap-4 mt-2">
        <details class="crud-edit"><summary>Edit</summary><form method="POST" action="{{ route('liabilities.update',$liability) }}" class="crud-form mt-3">@csrf @method('PATCH')
            <div><label class="text-sm" for="liability-name-{{ $liability->id }}">Nama liabilitas</label><input class="input mt-2" id="liability-name-{{ $liability->id }}" name="name" value="{{ $liability->name }}" required></div>
            <div><label class="text-sm" for="liability-type-{{ $liability->id }}">Jenis</label><select class="select mt-2" id="liability-type-{{ $liability->id }}" name="type">@foreach(['debt'=>'Personal Debt','credit_card'=>'Credit Card','loan'=>'Loan','other'=>'Other'] as $type=>$label)<option value="{{ $type }}" @selected($liability->type===$type)>{{ $label }}</option>@endforeach</select></div>
            <div><label class="text-sm" for="liability-value-{{ $liability->id }}">Nilai</label><input class="input mt-2" id="liability-value-{{ $liability->id }}" type="number" step="0.01" name="value" value="{{ $liability->value }}" required></div>
            <div><label class="text-sm" for="liability-date-{{ $liability->id }}">Tanggal nilai</label><input class="input mt-2" id="liability-date-{{ $liability->id }}" type="date" name="valued_at" value="{{ $liability->valued_at?->format('Y-m-d') }}"></div>
            <button class="btn btn-primary">Perbarui Liabilitas</button>
        </form></details>
        <form method="POST" action="{{ route('liabilities.destroy',$liability) }}" onsubmit="return confirm('Hapus liabilitas ini?')">@csrf @method('DELETE')<button class="text-red-400 text-sm">Hapus</button></form>
    </div>
</div>
@empty<p class="text-gray-500">Belum ada liabilitas.</p>@endforelse
<form method="POST" action="{{ route('liabilities.store') }}" class="crud-inline-form grid md:grid-cols-2 gap-3 mt-5">@csrf<input class="input" name="name" placeholder="Nama liabilitas" required><select class="select" name="type"><option value="debt">Personal Debt</option><option value="credit_card">Credit Card</option><option value="loan">Loan</option><option value="other">Other</option></select><input class="input" type="number" step="0.01" name="value" placeholder="Nilai liabilitas" required><input class="input" type="date" name="valued_at" value="{{ now()->format('Y-m-d') }}"><button class="btn btn-primary md:col-span-2">Tambah Liabilitas</button></form>
</div>
</div>
@endsection
