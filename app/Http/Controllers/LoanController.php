<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        return Loan::with('details.item', 'user')->get();
    }

    public function store(Request $request)
    {
        return DB::transaction(function () use ($request) {

            $loan = Loan::create([
                'user_id' => $request->user_id,
                'loan_date' => $request->loan_date,
                'status' => 'pending'
            ]);

            foreach ($request->items as $item) {
                LoanDetail::create([
                    'loan_id' => $loan->id,
                    'item_id' => $item['item_id'],
                    'quantity' => $item['quantity']
                ]);
            }

            return $loan->load('details');
        });
    }

    public function show($id)
    {
        return Loan::with('details.item')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            abort(403);
        }

        $loan = Loan::with('details.item')->findOrFail($id);
        $data = $request->validate([
            'status' => 'required|in:pending,disetujui,ditolak,dikembalikan',
        ]);

        $oldStatus = $loan->status;

        if (in_array($data['status'], ['ditolak', 'dikembalikan']) && !in_array($oldStatus, ['ditolak', 'dikembalikan'])) {
            DB::transaction(function () use ($loan, $data, $oldStatus) {
                $loan->status = $data['status'];
                if (!$loan->return_date) {
                    $loan->return_date = now();
                }
                $loan->save();

                foreach ($loan->details as $detail) {
                    $item = $detail->item;
                    if (! $item) {
                        continue;
                    }

                    $item->quantity += $detail->quantity;
                    if ($item->quantity > 0) {
                        $item->status = 'tersedia';
                    }
                    $item->save();
                }
            });
        } else {
            $loan->update($data);
        }

        // Log status change
        $action = match($data['status']) {
            'disetujui' => 'approved',
            'ditolak' => 'rejected',
            'dikembalikan' => 'returned',
            default => 'updated'
        };

        ActivityLog::create([
            'user_id' => Auth::id(),
            'item_id' => $loan->details->first()?->item_id,
            'action' => $action,
            'description' => "Peminjaman barang oleh {$loan->user->name} {$action}"
        ]);

        if ($request->wantsJson()) {
            return $loan;
        }

        return redirect()->back()->with('success', 'Status peminjaman berhasil diperbarui');
    }

    public function destroy($id)
    {
        Loan::destroy($id);
        return response()->json(['message' => 'deleted']);
    }
    public function pinjam($id)
{
    return \DB::transaction(function () use ($id) {

        $item = Item::findOrFail($id);

        // cek stok
        if ($item->quantity <= 0) {
            return back()->with('error', 'Stok habis');
        }

        // buat loan
        $loan = Loan::create([
            'user_id' => Auth::id(),
            'loan_date' => now(),
            'status' => 'pending'
        ]);

        // detail loan
        LoanDetail::create([
            'loan_id' => $loan->id,
            'item_id' => $item->id,
            'quantity' => 1
        ]);

        // kurangi stok
        $item->quantity -= 1;

        // update status otomatis
        if ($item->quantity == 0) {
            $item->status = 'dipinjam';
        }

        $item->save();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'action' => 'borrowed',
            'description' => "Barang '{$item->name}' dipinjam oleh " . Auth::user()->name
        ]);

        return back()->with('success', 'Barang berhasil dipinjam');
    });
}
}
