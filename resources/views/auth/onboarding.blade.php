@extends('layouts.app')
@section('title','Onboarding — MyFinance')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4"><div class="glass w-full max-w-xl card">
<h1 class="text-2xl font-bold">Mari Atur Keuangan Anda</h1><p class="text-gray-400 mt-1 mb-6">Isi profil finansial awal Anda.</p>
<form method="POST" action="{{ route('onboarding') }}" class="crud-form grid md:grid-cols-2 gap-4">@csrf
<div><label class="text-sm">Nama</label><input class="input mt-2" name="name" value="{{ old('name', auth()->user()->name) }}" required></div>
<div><label class="text-sm">Mata Uang</label><select class="select mt-2" name="currency"><option value="IDR">IDR</option><option value="USD">USD</option></select></div>
<div><label class="text-sm">Zona Waktu</label><input class="input mt-2" name="timezone" value="Asia/Jakarta" required></div>
<div><label class="text-sm">Pendapatan Bulanan</label><input class="input mt-2" type="number" name="monthly_income" value="{{ old('monthly_income') }}"></div>
<div><label class="text-sm">Target Tabungan</label><input class="input mt-2" type="number" name="savings_target" value="{{ old('savings_target') }}"></div>
<div><label class="text-sm">Tujuan Finansial</label><input class="input mt-2" name="financial_goal" value="{{ old('financial_goal') }}"></div>
<button class="btn btn-primary md:col-span-2 mt-2">Mulai Gunakan MyFinance</button>
</form></div></div>
@endsection
