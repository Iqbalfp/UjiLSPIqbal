<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\Loan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function activityLogs()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $logs = ActivityLog::with(['user', 'item'])->latest()->paginate(20);

        return view('admin.activity-logs', compact('logs'));
    }

    public function generateReport(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $logs = ActivityLog::with(['user', 'item'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();

        $items = Item::with('category')->get();
        $loans = Loan::with(['user', 'details.item'])->whereBetween('created_at', [$startDate, $endDate])->get();

        $pdf = Pdf::loadView('admin.report-pdf', compact('logs', 'items', 'loans', 'startDate', 'endDate'));

        return $pdf->download('laporan-inventaris-' . $startDate . '-to-' . $endDate . '.pdf');
    }
}
