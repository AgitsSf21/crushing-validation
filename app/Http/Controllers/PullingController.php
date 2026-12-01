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

        $validatedAt = ($status == 'Waiting') ? null : Carbon::now();
        $validatedBy = ($status == 'Waiting') ? null : $user->username . ' (' . $user->npk . ')';

        $item->update([
            'validation_status' => $status,
            'validated_at' => $validatedAt,
            'validated_by' => $validatedBy,
        ]);

        $logDesc = ($status == 'Waiting')
            ? 'Reset validasi part ' . $item->part_number . ' kembali ke Menunggu'
            : 'Validasi Part ' . $item->part_number . ' : Status menjadi ' . $status;

        ActivityLog::create([
            'ticket_id' => $item->ticket_id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => $logDesc,
        ]);

        $message = ($status == 'Waiting')
            ? 'Validasi part ' . $item->part_number . ' berhasil di-reset ke status Menunggu.'
            : 'Status item part ' . $item->part_number . ' berhasil diperbarui menjadi ' . $status . '.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $status,
                'item_id' => $id,
            ]);
        }

        return back()->with('success', $message);
    }

    public function uploadItemPhoto(Request $request, $id)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $item = CrushingTransaction::findOrFail($id);
        $user = Auth::user();

        $path = $request->file('photo')->store('tickets/parts', 'public');
        $item->update(['photo_path' => $path]);

        ActivityLog::create([
            'ticket_id' => $item->ticket_id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Mengunggah bukti foto untuk part ' . $item->part_number,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Foto bukti part berhasil diunggah.',
                'photo_url' => asset('storage/' . $path),
            ]);
        }

        return back()->with('success', 'Foto bukti part ' . $item->part_number . ' berhasil diunggah.');
    }

    public function updateItemDescription(Request $request, $id)
    {
        $request->validate([
            'description' => 'nullable|string|max:1000',
        ]);

        $item = CrushingTransaction::findOrFail($id);
        $user = Auth::user();

        $item->update(['description' => $request->description]);

        ActivityLog::create([
            'ticket_id' => $item->ticket_id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Memperbarui rincian/uraian part ' . $item->part_number,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Uraian detail part berhasil disimpan.',
                'description' => $item->description,
            ]);
        }

        return back()->with('success', 'Uraian detail part ' . $item->part_number . ' berhasil disimpan.');
    }

    public function escalateToLeader(Request $request, $ticketNumber)
    {
        $request->validate([
            'need_leader_reason' => 'nullable|string|max:255',
            'pulling_chat_alert' => 'nullable|string|max:1000',
        ]);

        $ticket = CrushingTicket::with('transactions')->where('ticket_number', $ticketNumber)->firstOrFail();
        $user = Auth::user();

        $chatAlert = trim($request->input('pulling_chat_alert', ''));
        $rejectedCount = $ticket->transactions->where('validation_status', 'Rejected')->count();
        if ($rejectedCount > 0) {
            $reason = 'Terdapat ' . $rejectedCount . ' part fisik yang ditolak saat verifikasi pulling.';
        } else {
            $reason = 'Catatan eskalasi verifikasi pulling dari operator.';
        }

        $ticket->update([
            'status' => 'Need Leader Approval',
            'need_leader_reason' => $reason,
            'pulling_chat_alert' => $chatAlert ?: null,
        ]);

        ActivityLog::create([
            'ticket_id' => $ticket->id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Eskalasi ke Leader: ' . $reason . (!empty($chatAlert) ? ' | Chat Alert: ' . $chatAlert : ''),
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

    public function completePulling(Request $request, $ticketNumber)
    {
        $ticket = CrushingTicket::with('transactions')->where('ticket_number', $ticketNumber)->firstOrFail();
        $user = Auth::user();

        $unvalidated = $ticket->transactions->where('validation_status', 'Waiting')->count();
        if ($unvalidated > 0) {
            return back()->with('error', 'Masih ada ' . $unvalidated . ' part yang belum divalidasi.');
        }

        $actionType = $request->input('action_type', 'approve');
        $chatAlert = trim($request->input('pulling_chat_alert', ''));
        $hasRejected = $ticket->transactions->where('validation_status', 'Rejected')->count() > 0;

        // Jika aksi adalah Kirim ke Leader ATAU terdapat part yang Ditolak
        if ($actionType === 'leader' || $hasRejected) {
            $rejectedCount = $ticket->transactions->where('validation_status', 'Rejected')->count();
            if ($rejectedCount > 0) {
                $reason = 'Terdapat ' . $rejectedCount . ' part fisik yang ditolak saat verifikasi pulling.';
            } else {
                $reason = 'Eskalasi verifikasi pulling dari operator.';
            }

            $ticket->update([
                'status' => 'Need Leader Approval',
                'need_leader_reason' => $reason,
                'pulling_chat_alert' => $chatAlert ?: null,
                'approved_at' => null,
                'approved_by' => null,
            ]);

            ActivityLog::create([
                'ticket_id' => $ticket->id,
                'actor' => $user->username . ' (' . $user->npk . ')',
                'activity' => 'Eskalasi ke Leader Review: ' . $reason . (!empty($chatAlert) ? ' | Catatan: ' . $chatAlert : ''),
            ]);

            return redirect()->route('pulling.index')->with('warning', 'Tiket ' . $ticketNumber . ' berhasil dikirim ke Leader Review.');
        }

        // Aksi adalah Approve (Semua part Sesuai)
        $ticket->update([
            'status' => 'Approved',
            'approved_at' => Carbon::now(),
            'approved_by' => $user->username . ' (' . $user->npk . ')',
            'need_leader_reason' => null,
            'pulling_chat_alert' => $chatAlert ?: null,
        ]);

        ActivityLog::create([
            'ticket_id' => $ticket->id,
            'actor' => $user->username . ' (' . $user->npk . ')',
            'activity' => 'Pulling selesai dan disetujui (Status: Approved)' . (!empty($chatAlert) ? ' | Catatan: ' . $chatAlert : ''),
        ]);

        return redirect()->route('pulling.index')->with('success', 'Tiket ' . $ticketNumber . ' selesai divalidasi dan disetujui.');
    }
}
