<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Item;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $items = Item::all();

        if ($users->isEmpty() || $items->isEmpty()) {
            return;
        }

        ActivityLog::create([
            'user_id' => $users->where('role', 'petugas')->first()->id ?? $users->first()->id,
            'item_id' => $items->first()->id,
            'action' => 'created',
            'description' => 'Barang baru ditambahkan ke inventaris'
        ]);

        ActivityLog::create([
            'user_id' => $users->where('role', 'staf')->first()->id ?? $users->first()->id,
            'item_id' => $items->first()->id,
            'action' => 'borrowed',
            'description' => 'Barang dipinjam untuk keperluan kantor'
        ]);

        ActivityLog::create([
            'user_id' => $users->where('role', 'petugas')->first()->id ?? $users->first()->id,
            'item_id' => $items->first()->id,
            'action' => 'updated',
            'description' => 'Status barang diperbarui'
        ]);
    }
}
