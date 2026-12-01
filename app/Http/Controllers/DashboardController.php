<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CrushingTicket;
use App\Models\CrushingTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // 1. KPI Counts
        $todayTicketsCount    = CrushingTicket::whereDate('created_at', $today)->count();
        $pendingPullingCount  = CrushingTicket::where('status', 'Pending Pulling')->count();
        $needLeaderCount      = CrushingTicket::where('status', 'Need Leader Approval')->count();
        $approvedPullingCount = CrushingTicket::where('status', 'Approved')->count();
        $marisCompletedCount  = CrushingTicket::where('status', 'MARIS Completed')->count();
        $totalTicketsCount    = CrushingTicket::count();
        $todayDateFormatted   = $today->format('Y-m-d');

        // 2. Scrap Metrics
        $totalPcsCrushed = CrushingTransaction::sum('quantity') ?? 0;
        $totalScrapCost  = CrushingTransaction::select(DB::raw('SUM(quantity * price) as total'))->value('total') ?? 0;

        // 3. Trend Chart Data (Last chronological dates)
        $trendData = CrushingTicket::select(
                DB::raw("DATE_FORMAT(created_at, '%d %b') as date_label"),
                DB::raw("COUNT(id) as ticket_count")
            )
            ->groupBy('date_label')
            ->orderBy(DB::raw('MIN(created_at)'), 'ASC')
            ->limit(10)
            ->get();

        $chartDates        = $trendData->pluck('date_label')->toArray();
        $chartTicketCounts = $trendData->pluck('ticket_count')->toArray();

        // 4. Line Distribution (Doughnut Chart)
        $lineData = CrushingTicket::select('line', DB::raw('COUNT(*) as total'))
            ->groupBy('line')
            ->orderBy('total', 'desc')
            ->limit(6)
            ->get();
        $lineLabels = $lineData->pluck('line')->toArray();
        $lineCounts = $lineData->pluck('total')->toArray();

        // 5. Top 5 Part Scrap
        $topParts = CrushingTransaction::select(
                'part_number',
                'part_name',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(quantity * price) as total_val')
            )
            ->groupBy('part_number', 'part_name')
            ->orderBy('total_qty', 'desc')
            ->limit(5)
            ->get();

        // 6. Recent Tickets with Transactions
        $recentTickets = CrushingTicket::with('transactions')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'todayTicketsCount',
            'pendingPullingCount',
            'needLeaderCount',
            'approvedPullingCount',
            'marisCompletedCount',
            'totalTicketsCount',
            'todayDateFormatted',
            'totalPcsCrushed',
            'totalScrapCost',
            'chartDates',
            'chartTicketCounts',
            'lineLabels',
            'lineCounts',
            'topParts',
            'recentTickets'
        ));
    }
}
