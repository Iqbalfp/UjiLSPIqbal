@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="mx-auto max-w-md rounded-3xl bg-white p-8 shadow-lg">
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-semibold text-slate-900">Login</h1>
        <p class="text-slate-500">Masuk untuk mengakses dashboard inventaris.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('web.login.submit') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700">Email</label>
            <input type="email" name="email" required class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Password</label>
            <input type="password" name="password" required class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
        </div>

        <button type="submit" class="w-full rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Login</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Belum punya akun? <a href="{{ route('web.register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Daftar sekarang</a>
    </p>
</div>
@endsection
