@extends('layouts.app')
@section('title',($transaction?'Edit':'Tambah').' Transaction — MyFinance')
@section('content')
<div class="max-w-3xl mx-auto"><div class="page-header mb-6"><p class="text-gray-400 text-sm">Money Management</p><h1 class="text-2xl font-bold">{{ $transaction?'Edit':'Tambah' }} Transaction</h1></div>
<form class="glass card crud-form grid md:grid-cols-2 gap-4" method="POST" enctype="multipart/form-data" action="{{ $transaction?route('transactions.update',$transaction):route('transactions.store') }}">@csrf @if($transaction)@method('PUT')@endif
<div class="md:col-span-2"><label class="text-sm">Nama Transaksi</label><input class="input mt-2" name="name" value="{{ old('name',$transaction->name ?? '') }}" required></div>
<div><label class="text-sm">Jenis</label><select class="select mt-2" name="type" id="type"><option value="income" @selected(old('type',$transaction->type ?? '')==='income')>Income</option><option value="expense" @selected(old('type',$transaction->type ?? '')==='expense')>Expense</option><option value="transfer" @selected(old('type',$transaction->type ?? '')==='transfer')>Transfer</option><option value="savings" @selected(old('type',$transaction->type ?? '')==='savings')>Savings</option></select></div>
<div><label class="text-sm">Nominal</label><input class="input mt-2" type="number" step="0.01" name="amount" value="{{ old('amount',$transaction->amount ?? '') }}" required></div>
<div><label class="text-sm">Akun</label><select class="select mt-2" name="account_id" required><option value="">Pilih akun</option>@foreach($accounts as $account)<option value="{{ $account->id }}" @selected(old('account_id',$transaction->account_id ?? '')==$account->id)>{{ $account->name }}</option>@endforeach</select></div>
<div><label class="text-sm">Akun Tujuan (Transfer)</label><select class="select mt-2" name="transfer_account_id"><option value="">-</option>@foreach($accounts as $account)<option value="{{ $account->id }}" @selected(old('transfer_account_id',$transaction->transfer_account_id ?? '')==$account->id)>{{ $account->name }}</option>@endforeach</select></div>
<div><label class="text-sm">Kategori</label><select class="select mt-2" name="category_id"><option value="">Tanpa kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$transaction->category_id ?? '')==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
<div><label class="text-sm">Tanggal</label><input class="input mt-2" type="date" name="transaction_date" value="{{ old('transaction_date',isset($transaction)?$transaction->transaction_date->format('Y-m-d'):now()->format('Y-m-d')) }}" required></div>
<div><label class="text-sm">Waktu</label><input class="input mt-2" type="time" name="transaction_time" value="{{ old('transaction_time',$transaction->transaction_time ?? '') }}"></div>
<div><label class="text-sm">Metode Pembayaran</label><input class="input mt-2" name="payment_method" value="{{ old('payment_method',$transaction->payment_method ?? '') }}" placeholder="Cash / Bank / E-Wallet"></div>
<div><label class="text-sm">Tags</label><input class="input mt-2" name="tags" value="{{ old('tags',isset($transaction)&&is_array($transaction->tags)?implode(',',$transaction->tags):'') }}" placeholder="tag1, tag2"></div>
<div class="md:col-span-2"><label class="text-sm">Catatan</label><textarea class="input mt-2" name="notes" rows="3">{{ old('notes',$transaction->notes ?? '') }}</textarea></div>
<div class="md:col-span-2"><label class="text-sm">Bukti transaksi (JPG, PNG, PDF; max 2 MB)</label><input class="input mt-2" type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf">@if($transaction?->attachment)<p class="text-xs text-gray-400 mt-2">Bukti transaksi sudah terlampir.</p>@endif</div>
@if($errors->any())<div class="md:col-span-2 text-red-400 text-sm">{{ $errors->first() }}</div>@endif
<div class="md:col-span-2 flex gap-3"><button class="btn btn-primary">Simpan</button><a class="btn btn-ghost" href="{{ route('transactions.index') }}">Batal</a></div>
</form></div>
@endsection
