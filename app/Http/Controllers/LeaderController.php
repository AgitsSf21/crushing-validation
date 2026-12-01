<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CrushingTicket;
use App\Models\CrushingTransaction;
use App\Models\NgType;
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

        $ngTypes = NgType::orderBy('name')->get();

        return view('leader.review', compact('ticket', 'ngTypes'));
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

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Quantity part diperbarui.',
                'quantity' => $item->quantity,
            ]);
        }

        return back()->with('success', 'Quantity part diperbarui.');
    }

    public function updateItemNg(Request $request, $id)
    {
        $request->validate(['jenis_ng' => 'required|string|max:100']);
        $item = CrushingTransaction::findOrFail($id);
        $oldNg = $item->jenis_ng ?? 'Standard';
        $user = Auth::user();

        $item->update(['jenis_ng' => $request->jenis_ng]);

        ActivityLog::create([
            'ticket_id' => $item->ticket_id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Leader mengubah Jenis NG Part ' . $item->part_number . ' : ' . $oldNg . ' → ' . $request->jenis_ng,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Jenis NG part berhasil diperbarui.',
                'jenis_ng' => $item->jenis_ng,
            ]);
        }

        return back()->with('success', 'Jenis NG part ' . $item->part_number . ' berhasil diperbarui.');
    }

    public function deleteItem($id)
    {
        $item = CrushingTransaction::findOrFail($id);
        $ticketId = $item->ticket_id;
        $ticket = CrushingTicket::findOrFail($ticketId);
        $partNumber = $item->part_number;
        $user = Auth::user();

        $item->delete();

        $remainingCount = $ticket->transactions()->count();

        // Jika seluruh part pada tiket telah dihapus, batalkan tiket secara otomatis
        if ($remainingCount == 0) {
            $ticket->update([
                'status' => 'Cancelled',
            ]);

            ActivityLog::create([
                'ticket_id' => $ticketId,
                'actor' => $user->username . ' (' . $user->npk . ')',
                'activity' => 'Leader menghapus part terakhir (' . $partNumber . '). Tiket otomatis dibatalkan (Status: Cancelled).',
            ]);

            return redirect()->route('leader.index')->with('warning', 'Part terakhir (' . $partNumber . ') berhasil dihapus. Tiket ' . $ticket->ticket_number . ' otomatis dibatalkan (Cancelled) karena tidak memiliki komponen part.');
        }

        ActivityLog::create([
            'ticket_id' => $ticketId,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Leader menghapus Part ' . $partNumber . ' dari tiket. Sisa ' . $remainingCount . ' part.',
        ]);

        return back()->with('success', 'Part ' . $partNumber . ' berhasil dihapus dari tiket (Sisa ' . $remainingCount . ' part).');
    }

    public function returnToPulling(Request $request, $ticketNumber)
    {
        $request->validate([
            'leader_notes' => 'nullable|string|max:1000',
        ]);

        $ticket = CrushingTicket::with('transactions')->where('ticket_number', $ticketNumber)->firstOrFail();

        // Validasi pengaman: Tiket kosong tidak dapat dikembalikan ke Pulling
        if ($ticket->transactions->count() == 0) {
            return back()->with('error', 'Tiket tidak dapat dikembalikan ke Pulling karena tidak memiliki item part.');
        }

        $user = Auth::user();

        $leaderNotes = trim($request->input('leader_notes', ''));
        $notesToSave = $leaderNotes ?: 'Telah direview dan disesuaikan oleh Leader. Silakan validasi ulang fisik part.';

        // 1. Update status tiket kembali ke Pending Pulling & simpan catatan koreksi Leader
        $ticket->update([
            'status' => 'Pending Pulling',
            'leader_notes' => $notesToSave,
            'approved_at' => null,
            'approved_by' => null,
        ]);

        // 2. Reset status validasi seluruh item part ke Waiting
        foreach ($ticket->transactions as $item) {
            $item->update([
                'validation_status' => 'Waiting',
                'validated_at' => null,
                'validated_by' => null,
            ]);
        }

        // 3. Catat riwayat activity log
        ActivityLog::create([
            'ticket_id' => $ticket->id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Leader mengoreksi tiket dan mengembalikan ke Pulling untuk validasi ulang' . (!empty($leaderNotes) ? ' | Catatan: ' . $leaderNotes : ''),
        ]);

        return redirect()->route('leader.index')->with('success', 'Tiket ' . $ticketNumber . ' berhasil dikembalikan ke Pulling untuk validasi ulang.');
    }

    public function approve(Request $request, $ticketNumber)
    {
        $ticket = CrushingTicket::with('transactions')->where('ticket_number', $ticketNumber)->firstOrFail();

        // Validasi pengaman: Tiket kosong tidak dapat disetujui
        if ($ticket->transactions->count() == 0) {
            return back()->with('error', 'Tiket tidak dapat disetujui karena tidak memiliki item part.');
        }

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