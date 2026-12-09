@extends('layouts.app')
@section('title','MyFinance')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="glass card max-w-xl text-center">
        <div class="brand mb-3"><span>◆</span> MyFinance</div>
        <p class="text-gray-400 mb-6">Take Control. Build Wealth. Live Better.</p>
        <a class="btn btn-primary" href="{{ route('login') }}">Masuk ke MyFinance</a>
        <a class="btn btn-ghost ml-2" href="{{ route('register') }}">Buat akun</a>
    </div>
</div>
@endsection
