@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="mx-auto max-w-3xl rounded-3xl bg-white p-8 shadow-sm">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-slate-900">Tambah Barang Baru</h1>
        <p class="mt-2 text-sm text-slate-500">Isi detail barang yang ingin ditambahkan ke inventaris.</p>
    </div>

    <form method="POST" action="{{ route('web.items.store') }}" class="space-y-6">
        @csrf
        @include('items.form')
    </form>
</div>
@endsection
