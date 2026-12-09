@extends('layouts.app')
@section('title','Login — MyFinance')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
<div class="glass w-full max-w-md card">
<div class="brand mb-2"><span>◆</span> MyFinance</div><p class="text-sm text-gray-400 mb-7">Take Control. Build Wealth. Live Better.</p>
@if(session('status'))<div class="text-sm text-green-400 mb-4">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
<div><label class="text-sm text-gray-300">Email</label><input class="input mt-2" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
<div><label class="text-sm text-gray-300" for="login-password">Password</label><div class="relative mt-2"><input class="input pr-12" id="login-password" type="password" name="password" autocomplete="current-password" required><button class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-white" type="button" data-password-toggle aria-controls="login-password" aria-label="Tampilkan password" aria-pressed="false"><i class="password-toggle-show" data-lucide="eye" width="18" aria-hidden="true"></i><i class="password-toggle-hide hidden" data-lucide="eye-off" width="18" aria-hidden="true"></i></button></div></div>
<label class="text-sm text-gray-400 flex gap-2 items-center"><input type="checkbox" name="remember"> Remember me</label>
@if($errors->any())<div class="text-sm text-red-400">{{ $errors->first() }}</div>@endif
<button class="btn btn-primary w-full">Masuk</button>
</form>
<p class="text-sm text-center text-gray-400 mt-6">Belum punya akun? <a class="text-violet-300" href="{{ route('register') }}">Daftar</a></p>
</div></div>
@endsection
