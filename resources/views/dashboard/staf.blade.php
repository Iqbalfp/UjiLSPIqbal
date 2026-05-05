@extends('layouts.app')

@section('title', 'Dashboard Staf')

@section('content')
<div class="space-y-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm text-slate-500">Selamat datang,</p>
                <h1 class="text-3xl font-semibold text-slate-900">{{ auth()->user()->name }}</h1>
                <p class="mt-2 text-slate-600">Kelola inventaris dan pantau riwayat peminjaman barang Anda di sini.</p>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-sm text-slate-500">Total Barang</div>
                    <div class="mt-2 text-2xl font-semibold text-slate-900">{{ $items->count() }}</div>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-sm text-slate-500">Stok Tersedia</div>
                    <div class="mt-2 text-2xl font-semibold text-slate-900">{{ $items->sum('quantity') }}</div>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <div class="text-sm text-slate-500">{{ auth()->user()->role === 'petugas' ? 'Total Permintaan' : 'Pinjaman Saya' }}</div>
                    <div class="mt-2 text-2xl font-semibold text-slate-900">{{ $loans->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-900 mb-4">Panel Admin</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('web.admin.activity-logs') }}" class="block p-4 border border-slate-200 rounded-lg hover:bg-slate-50">
                    <h3 class="font-semibold text-slate-900">Log Aktivitas</h3>
                    <p class="text-sm text-slate-500 mt-1">Lihat semua aktivitas sistem (edit, pinjam, hapus barang)</p>
                </a>
                <a href="{{ route('web.admin.report') }}" class="block p-4 border border-slate-200 rounded-lg hover:bg-slate-50">
                    <h3 class="font-semibold text-slate-900">Print Laporan</h3>
                    <p class="text-sm text-slate-500 mt-1">Generate dan download laporan PDF inventaris</p>
                </a>
            </div>
        </section>
    @endif

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Daftar Inventaris</h2>
                <p class="mt-1 text-sm text-slate-500">Lihat ketersediaan dan pinjam barang secara cepat.</p>
            </div>
            @if(auth()->user()->role === 'petugas')
                <a href="{{ route('web.items.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Tambah Barang</a>
            @endif
        </div>
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Kode</th>
                        <th class="px-4 py-3 text-left font-medium">Nama Barang</th>
                        <th class="px-4 py-3 text-left font-medium">Kategori</th>
                        <th class="px-4 py-3 text-right font-medium">Qty</th>
                        <th class="px-4 py-3 text-left font-medium">Status</th>
                        <th class="px-4 py-3 text-center font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($items as $item)
                        <tr>
                            <td class="px-4 py-4 text-slate-700">{{ $item->code }}</td>
                            <td class="px-4 py-4 text-slate-700">{{ $item->name }}</td>
                            <td class="px-4 py-4 text-slate-700">{{ $item->category->name ?? 'Umum' }}</td>
                            <td class="px-4 py-4 text-right text-slate-700">{{ $item->quantity }}</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $item->status === 'dipinjam' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ ucfirst($item->status ?? 'tersedia') }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    @if($item->quantity > 0)
                                        <form method="POST" action="{{ route('web.pinjam', $item->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Pinjam</button>
                                        </form>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-4 py-2 text-sm text-slate-500">Habis</span>
                                    @endif

                                    @if(auth()->user()->role === 'petugas')
                                        <div class="flex flex-wrap justify-center gap-2">
                                            <a href="{{ route('web.items.edit', $item->id) }}" class="rounded-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 hover:bg-slate-100">Edit</a>
                                            <form method="POST" action="{{ route('web.items.destroy', $item->id) }}" onsubmit="return confirm('Hapus barang ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-full bg-rose-600 px-3 py-2 text-sm font-semibold text-white hover:bg-rose-700">Hapus</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada data inventaris.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Riwayat Peminjaman</h2>
                <p class="mt-1 text-sm text-slate-500">{{ auth()->user()->role === 'petugas' ? 'Kelola status peminjaman dan tinjau permintaan barang.' : 'Catatan pinjaman barang yang Anda lakukan.' }}</p>
            </div>
        </div>
        <div class="mt-6 space-y-4">
            @forelse($loans as $loan)
                @php
                    $statusClasses = 'bg-slate-100 text-slate-700';
                    if ($loan->status === 'pending') {
                        $statusClasses = 'bg-amber-100 text-amber-700';
                    } elseif ($loan->status === 'disetujui') {
                        $statusClasses = 'bg-sky-100 text-sky-700';
                    } elseif ($loan->status === 'ditolak') {
                        $statusClasses = 'bg-rose-100 text-rose-700';
                    } elseif ($loan->status === 'dikembalikan') {
                        $statusClasses = 'bg-emerald-100 text-emerald-700';
                    }
                @endphp
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Tanggal pinjam</p>
                            <p class="font-semibold text-slate-900">{{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y H:i') }}</p>
                            @if(auth()->user()->role === 'petugas')
                                <p class="mt-1 text-sm text-slate-500">User: {{ $loan->user->name ?? '-' }}</p>
                            @endif
                        </div>
                        <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $statusClasses }}">{{ ucfirst($loan->status) }}</span>
                    </div>
                    <div class="mt-4 border-t border-slate-200 pt-4">
                        <h3 class="text-sm font-semibold text-slate-900">Detail Barang</h3>
                        <ul class="mt-3 space-y-2 text-slate-700">
                            @foreach($loan->details as $detail)
                                <li class="rounded-2xl bg-white px-4 py-3 shadow-sm">
                                    <div class="flex items-center justify-between gap-4">
                                        <div>
                                            <p class="font-medium">{{ $detail->item->name ?? 'Barang tidak ditemukan' }}</p>
                                            <p class="text-sm text-slate-500">Jumlah: {{ $detail->quantity }}</p>
                                        </div>
                                        <span class="text-sm text-slate-500">Kode: {{ $detail->item->code ?? '-' }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @if(auth()->user()->role === 'petugas')
                        <div class="mt-4 flex flex-wrap gap-3">
                            @if($loan->status === 'pending')
                                <form method="POST" action="{{ route('web.loans.update', $loan->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit" class="rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('web.loans.update', $loan->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit" class="rounded-full bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">Tolak</button>
                                </form>
                            @elseif($loan->status === 'disetujui')
                                <form method="POST" action="{{ route('web.loans.update', $loan->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="dikembalikan">
                                    <button type="submit" class="rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">Kembalikan</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-center text-slate-500">
                    Anda belum melakukan peminjaman barang.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
