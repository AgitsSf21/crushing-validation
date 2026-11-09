<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CrushingTicket;
use App\Models\CrushingTransaction;
use App\Models\ActivityLog;
use Carbon\Carbon;

class PullingController extends Controller
{
    public function index()
    {
        $tickets = CrushingTicket::with('transactions')
            ->where('status', 'Pending Pulling')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pulling.index', compact('tickets'));
    }

    public function verify($ticketNumber)
    {
        $ticket = CrushingTicket::with(['transactions', 'activities'])
            ->where('ticket_number', $ticketNumber)
            ->firstOrFail();

        return view('pulling.verify', compact('ticket'));
    }

    public function validateItem(Request $request, $id)
    {
        $item = CrushingTransaction::findOrFail($id);
        $user = Auth::user();

        $status = $request->input('status', 'Validated');

        $item->update([
            'validation_status' => $status,
            'validated_at' => Carbon::now(),
            'validated_by' => $user->username . ' (' . $user->npk . ')',
        ]);

        ActivityLog::create([
            'ticket_id' => $item->ticket_id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Validasi Part ' . $item->part_number . ' : Status menjadi ' . $status,
        ]);

        return back()->with('success', 'Status item part berhasil diperbarui.');
    }

    public function escalateToLeader(Request $request, $ticketNumber)
    {
        $request->validate([
            'need_leader_reason' => 'required|string|max:255',
        ]);

        $ticket = CrushingTicket::where('ticket_number', $ticketNumber)->firstOrFail();
        $user = Auth::user();

        $ticket->update([
            'status' => 'Need Leader Approval',
            'need_leader_reason' => $request->need_leader_reason,
        ]);

        ActivityLog::create([
            'ticket_id' => $ticket->id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Eskalasi ke Leader: ' . $request->need_leader_reason,
        ]);

        return redirect()->route('pulling.index')->with('warning', 'Tiket ' . $ticketNumber . ' dieskalasikan ke Leader.');
    }

    public function uploadPhoto(Request $request, $ticketNumber)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        $ticket = CrushingTicket::where('ticket_number', $ticketNumber)->firstOrFail();
        $user = Auth::user();

        $path = $request->file('photo')->store('tickets', 'public');

        ActivityLog::create([
            'ticket_id' => $ticket->id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Mengunggah bukti foto part: ' . basename($path),
        ]);

        return back()->with('success', 'Bukti foto berhasil diunggah.');
    }

    public function completePulling($ticketNumber)
    {
        $ticket = CrushingTicket::with('transactions')->where('ticket_number', $ticketNumber)->firstOrFail();
        $user = Auth::user();

        $unvalidated = $ticket->transactions->where('validation_status', 'Waiting')->count();
        if ($unvalidated > 0) {
            return back()->with('error', 'Masih ada ' . $unvalidated . ' part yang belum divalidasi.');
        }

        $ticket->update([
            'status' => 'Approved',
            'approved_at' => Carbon::now(),
            'approved_by' => $user->username . ' (' . $user->npk . ')',
        ]);

        ActivityLog::create([
            'ticket_id' => $ticket->id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Pulling selesai dan disetujui (Status: Approved)',
        ]);

        return redirect()->route('pulling.index')->with('success', 'Tiket ' . $ticketNumber . ' selesai divalidasi dan disetujui.');
    }
}