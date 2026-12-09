@extends('layouts.app')
@section('title','Daftar — MyFinance')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
<div class="glass w-full max-w-md card">
<div class="brand mb-6"><span>◆</span> MyFinance</div>
<form method="POST" action="{{ route('register') }}" class="space-y-4">@csrf
<div><label class="text-sm text-gray-300">Nama</label><input class="input mt-2" name="name" value="{{ old('name') }}" required></div>
<div><label class="text-sm text-gray-300">Email</label><input class="input mt-2" type="email" name="email" value="{{ old('email') }}" required></div>
<div><label class="text-sm text-gray-300" for="register-password">Password</label><div class="relative mt-2"><input class="input pr-12" id="register-password" type="password" name="password" autocomplete="new-password" required><button class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-white" type="button" data-password-toggle aria-controls="register-password" aria-label="Tampilkan password" aria-pressed="false"><i class="password-toggle-show" data-lucide="eye" width="18" aria-hidden="true"></i><i class="password-toggle-hide hidden" data-lucide="eye-off" width="18" aria-hidden="true"></i></button></div></div>
<div><label class="text-sm text-gray-300" for="register-password-confirmation">Konfirmasi Password</label><div class="relative mt-2"><input class="input pr-12" id="register-password-confirmation" type="password" name="password_confirmation" autocomplete="new-password" required><button class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-white" type="button" data-password-toggle aria-controls="register-password-confirmation" aria-label="Tampilkan password" aria-pressed="false"><i class="password-toggle-show" data-lucide="eye" width="18" aria-hidden="true"></i><i class="password-toggle-hide hidden" data-lucide="eye-off" width="18" aria-hidden="true"></i></button></div></div>
@if($errors->any())<div class="text-sm text-red-400">{{ $errors->first() }}</div>@endif
<button class="btn btn-primary w-full">Buat Akun</button>
</form>
<p class="text-sm text-center text-gray-400 mt-6">Sudah punya akun? <a class="text-violet-300" href="{{ route('login') }}">Masuk</a></p>
</div></div>
@endsection
