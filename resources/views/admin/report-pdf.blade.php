<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris - {{ $startDate }} sampai {{ $endDate }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f2f2f2; }
        .section-title { font-size: 18px; font-weight: bold; margin: 20px 0 10px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Inventaris</h1>
        <p>Periode: {{ $startDate }} sampai {{ $endDate }}</p>
        <p>Dibuat pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="section-title">Log Aktivitas</div>
    <table class="table">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>User</th>
                <th>Aksi</th>
                <th>Barang</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $log->user->name ?? 'N/A' }}</td>
                    <td>{{ ucfirst($log->action) }}</td>
                    <td>{{ $log->item->name ?? 'N/A' }}</td>
                    <td>{{ $log->description }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada log aktivitas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Daftar Barang</div>
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Kode</th>
                <th>Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name ?? 'N/A' }}</td>
                    <td>{{ $item->code }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Peminjaman</div>
    <table class="table">
        <thead>
            <tr>
                <th>User</th>
                <th>Tanggal Pinjam</th>
                <th>Status</th>
                <th>Barang Dipinjam</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $loan)
                <tr>
                    <td>{{ $loan->user->name }}</td>
                    <td>{{ $loan->created_at->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($loan->status) }}</td>
                    <td>
                        @foreach($loan->details as $detail)
                            {{ $detail->item->name }} ({{ $detail->quantity }}),
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Tidak ada peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
