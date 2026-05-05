@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="mx-auto max-w-md rounded-3xl bg-white p-8 shadow-lg">
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-semibold text-slate-900">Daftar Akun</h1>
        <p class="text-slate-500">Buat akun staf untuk mengakses dashboard inventaris.</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900">
            <ul class="list-disc space-y-1 pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('web.register.submit') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700">Nama</label>
            <input type="text" name="name" required class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Email</label>
            <input type="email" name="email" required class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Password</label>
            <input type="password" name="password" required class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none" />
        </div>

        <button type="submit" class="w-full rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Daftar</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Sudah punya akun? <a href="{{ route('web.login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Masuk</a>
    </p>
</div>
@endsection
