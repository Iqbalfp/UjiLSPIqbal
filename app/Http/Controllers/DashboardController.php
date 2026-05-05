<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // semua inventaris
        $items = Item::with('category')->get();

        // petugas bisa mengelola semua pinjaman, staf hanya melihat milik sendiri
        $loans = Loan::with('details.item', 'user');
        if (Auth::user()->role !== 'petugas') {
            $loans = $loans->where('user_id', Auth::id());
        }
        $loans = $loans->get();

        return view('dashboard.staf', compact('items', 'loans'));
    }
}
