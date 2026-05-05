@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="mx-auto max-w-3xl rounded-3xl bg-white p-8 shadow-sm">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-slate-900">Edit Barang</h1>
        <p class="mt-2 text-sm text-slate-500">Perbarui data barang sesuai kebutuhan.</p>
    </div>

    <form method="POST" action="{{ route('web.items.update', $item->id) }}" class="space-y-6">
        @csrf
        @method('PUT')
        @include('items.form')
    </form>
</div>
@endsection
