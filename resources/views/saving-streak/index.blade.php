@extends('layouts.app')
@section('title','Saving Streak — MyFinance')
@section('content')
<div class="flex items-center justify-between mb-6"><div><p class="text-gray-400 text-sm">Saving Streak Challenge</p><h1 class="text-2xl font-bold">Keep Your Momentum</h1></div><span class="glass card py-2 px-4 text-sm">Minimum setoran Rp {{ number_format($minimum,0,',','.') }}</span></div>
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-5">
<div class="glass card"><p class="text-xs text-gray-400">Current Streak</p><p class="stat-value mt-2">{{ $current }} days</p></div>
<div class="glass card"><p class="text-xs text-gray-400">Longest Streak</p><p class="stat-value mt-2">{{ $longest }} days</p></div>
<div class="glass card"><p class="text-xs text-gray-400">Saving Days</p><p class="stat-value mt-2">{{ $totalDays }}</p></div>
<div class="glass card"><p class="text-xs text-gray-400">This Month</p><p class="stat-value mt-2">{{ $monthlyDays }} days</p></div>
<div class="glass card"><p class="text-xs text-gray-400">Consistency</p><p class="stat-value mt-2">{{ $consistency }}%</p></div></div>
<div class="grid lg:grid-cols-3 gap-5"><div class="glass card lg:col-span-2"><h2 class="font-bold mb-4">Aktivitas Menabung Bulan Ini</h2><div class="grid grid-cols-7 gap-2">@for($day=1;$day<=$today->daysInMonth;$day++)@php($date=$today->copy()->startOfMonth()->day($day)->format('Y-m-d'))<div class="aspect-square rounded-xl flex items-center justify-center text-xs {{ in_array($date,$dates)?'text-white':'' }}" style="background:{{ in_array($date,$dates)?'linear-gradient(135deg,#7C3AED,#5B21B6)':'rgba(255,255,255,.055)' }}">{{ $day }}</div>@endfor</div></div>
<div class="glass card"><h2 class="font-bold mb-4">Ringkasan</h2><p class="text-gray-400 text-sm">Total nominal tersimpan</p><p class="stat-value mt-2">Rp {{ number_format($totalAmount,0,',','.') }}</p><div class="mt-6 space-y-3">@foreach([1=>'First Saving',3=>'3 Days',7=>'7 Days',30=>'30 Days'] as $days=>$label)<div class="flex items-center justify-between text-sm"><span>{{ $label }}</span><span class="{{ $current >= $days?'text-green-400':'text-gray-500' }}">{{ $current >= $days?'Unlocked':'Locked' }}</span></div>@endforeach</div></div></div>
@endsection
