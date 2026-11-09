<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\CrushingTicket;
use App\Models\MarisClosingPeriod;
use App\Models\MarisClosingTicket;
use App\Models\ActivityLog;
use Carbon\Carbon;

class MarisController extends Controller
{
    public function index()
    {
        $approvedTickets = CrushingTicket::with('transactions')
            ->where('status', 'Approved')
            ->orderBy('created_at', 'desc')
            ->get();

        $completedTickets = CrushingTicket::with(['transactions', 'closingTicket'])
            ->where('status', 'MARIS Completed')
            ->whereDoesntHave('closingTicket')
            ->orderBy('maris_input_at', 'desc')
            ->get();

        $recentPeriods = MarisClosingPeriod::with('closingTickets')
            ->orderBy('closed_at', 'desc')
            ->limit(5)
            ->get();

        return view('maris.index', compact('approvedTickets', 'completedTickets', 'recentPeriods'));
    }

    public function inputMarisNumber(Request $request, $ticketNumber)
    {
        $request->validate([
            'maris_transaction_number' => 'required|string|max:100',
        ]);

        $ticket = CrushingTicket::where('ticket_number', $ticketNumber)->firstOrFail();
        $user = Auth::user();

        $ticket->update([
            'status' => 'MARIS Completed',
            'maris_transaction_number' => $request->maris_transaction_number,
            'maris_input_at' => Carbon::now(),
            'maris_input_by' => $user->username . ' (' . $user->npk . ')',
        ]);

        ActivityLog::create([
            'ticket_id' => $ticket->id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Input No. Transaksi MARIS: ' . $request->maris_transaction_number . ' (Status: MARIS Completed)',
        ]);

        return back()->with('success', 'Nomor transaksi MARIS berhasil disimpan.');
    }

    public function closePeriod(Request $request)
    {
        $pendingTickets = CrushingTicket::with('transactions')
            ->where('status', 'MARIS Completed')
            ->whereNotNull('maris_transaction_number')
            ->whereDoesntHave('closingTicket')
            ->get();

        if ($pendingTickets->isEmpty()) {
            return back()->with('warning', 'Tidak ada tiket MARIS Completed baru yang siap ditutup periodenya.');
        }

        $user = Auth::user();
        $periodNumber = 'MCP-' . date('Ymd-His');
        $totalAmount = 0;

        foreach ($pendingTickets as $t) {
            $totalAmount += $t->total_amount;
        }

        DB::transaction(function () use ($periodNumber, $pendingTickets, $totalAmount, $user, $request) {
            $period = MarisClosingPeriod::create([
                'period_number' => $periodNumber,
                'closed_at' => Carbon::now(),
                'closed_by' => $user->username . ' (' . $user->npk . ')',
                'ticket_count' => $pendingTickets->count(),
                'total_amount' => $totalAmount,
                'notes' => $request->input('notes'),
            ]);

            foreach ($pendingTickets as $pt) {
                MarisClosingTicket::create([
                    'period_id' => $period->id,
                    'ticket_id' => $pt->id,
                    'ticket_number_snapshot' => $pt->ticket_number,
                    'maris_number_snapshot' => $pt->maris_transaction_number,
                    'amount_snapshot' => $pt->total_amount,
                ]);

                ActivityLog::create([
                    'ticket_id' => $pt->id,
                    'actor' => $user->username . ' (' . $user->npk . ')',
                    'activity' => 'Tiket masuk dalam penutupan transaksi MARIS Periode: ' . $periodNumber,
                ]);
            }
        });

        return back()->with('success', 'Penutupan Periode ' . $periodNumber . ' berhasil! (' . $pendingTickets->count() . ' tiket, Total: Rp ' . number_format($totalAmount, 0, ',', '.') . ')');
    }
}