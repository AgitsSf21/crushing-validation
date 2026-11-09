<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CrushingTicket;
use App\Models\CrushingTransaction;
use App\Models\ActivityLog;
use Carbon\Carbon;

class LeaderController extends Controller
{
    public function index()
    {
        $tickets = CrushingTicket::with('transactions')
            ->where('status', 'Need Leader Approval')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('leader.index', compact('tickets'));
    }

    public function review($ticketNumber)
    {
        $ticket = CrushingTicket::with(['transactions', 'activities'])
            ->where('ticket_number', $ticketNumber)
            ->firstOrFail();

        return view('leader.review', compact('ticket'));
    }

    public function updateItemQty(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $item = CrushingTransaction::findOrFail($id);
        $oldQty = $item->quantity;
        $user = Auth::user();

        $item->update(['quantity' => $request->quantity]);

        ActivityLog::create([
            'ticket_id' => $item->ticket_id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Leader mengubah Qty Part ' . $item->part_number . ' : ' . $oldQty . ' → ' . $request->quantity,
        ]);

        return back()->with('success', 'Quantity part diperbarui.');
    }

    public function deleteItem($id)
    {
        $item = CrushingTransaction::findOrFail($id);
        $ticketId = $item->ticket_id;
        $partNumber = $item->part_number;
        $user = Auth::user();

        $item->delete();

        ActivityLog::create([
            'ticket_id' => $ticketId,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Leader menghapus Part ' . $partNumber . ' dari tiket',
        ]);

        return back()->with('success', 'Part ' . $partNumber . ' berhasil dihapus dari tiket.');
    }

    public function approve(Request $request, $ticketNumber)
    {
        $ticket = CrushingTicket::where('ticket_number', $ticketNumber)->firstOrFail();
        $user = Auth::user();

        $ticket->update([
            'status' => 'Approved',
            'approved_at' => Carbon::now(),
            'approved_by' => $user->username . ' (' . $user->npk . ')',
        ]);

        ActivityLog::create([
            'ticket_id' => $ticket->id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Leader menyetujui tiket (Status: Approved)',
        ]);

        return redirect()->route('leader.index')->with('success', 'Tiket ' . $ticketNumber . ' berhasil diapprove!');
    }
}