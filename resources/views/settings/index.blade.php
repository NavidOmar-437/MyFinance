@extends('layouts.app')
@section('title','Settings — MyFinance')
@section('content')
<div class="page-header mb-6"><p class="text-gray-400 text-sm">Account Preferences</p><h1 class="text-2xl font-bold">Settings</h1></div>
<form method="POST" action="{{ route('settings.update') }}" class="glass card crud-form grid md:grid-cols-2 gap-4 max-w-3xl">@csrf @method('PUT')
<div><label class="text-sm">Name</label><input class="input mt-2" name="name" value="{{ old('name',auth()->user()->name) }}" required></div>
<div><label class="text-sm">Currency</label><select class="select mt-2" name="currency"><option value="IDR" @selected(auth()->user()->currency==='IDR')>IDR</option><option value="USD" @selected(auth()->user()->currency==='USD')>USD</option><option value="EUR" @selected(auth()->user()->currency==='EUR')>EUR</option></select></div>
<div><label class="text-sm">Timezone</label><input class="input mt-2" name="timezone" value="{{ old('timezone',auth()->user()->timezone) }}" required></div>
<div><label class="text-sm">Date format</label><select class="select mt-2" name="date_format">@foreach(['d/m/Y','m/d/Y','Y-m-d'] as $format)<option value="{{ $format }}" @selected(auth()->user()->date_format===$format)>{{ $format }}</option>@endforeach</select></div>
<div><label class="text-sm">Monthly income</label><input class="input mt-2" type="number" step="0.01" name="monthly_income" value="{{ auth()->user()->monthly_income }}"></div>
<div><label class="text-sm">Savings target</label><input class="input mt-2" type="number" step="0.01" name="savings_target" value="{{ auth()->user()->savings_target }}"></div>
<div><label class="text-sm">Theme</label><select class="select mt-2" name="theme"><option value="dark" @selected(($settings?->theme??'dark')==='dark')>Dark</option><option value="light" @selected(($settings?->theme??'dark')==='light')>Light</option></select></div>
<div><label class="text-sm">Minimum saving streak amount</label><input class="input mt-2" type="number" step="0.01" name="minimum_saving_streak" value="{{ $settings?->minimum_saving_streak??10000 }}" required></div>
@if($errors->any())<div class="md:col-span-2 text-red-400 text-sm">{{ $errors->first() }}</div>@endif
<button class="btn btn-primary md:col-span-2">Save settings</button></form>
@endsection
