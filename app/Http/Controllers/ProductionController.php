<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Part;
use App\Models\CrushingTicket;
use App\Models\CrushingTransaction;
use App\Models\NgClassification;
use App\Models\NgType;
use App\Models\ActivityLog;
use Carbon\Carbon;

class ProductionController extends Controller
{
    private function getTempTicket()
    {
        if (!session()->has('temp_ticket')) {
            session(['temp_ticket' => (string) Str::uuid()]);
        }
        return session('temp_ticket');
    }

    public function index()
    {
        $tempTicket = $this->getTempTicket();

        $lines = Part::select('line')->distinct()->orderBy('line')->pluck('line');
        $parts = Part::orderBy('line')->orderBy('model')->orderBy('part_name')->get();
        $ngClassifications = NgClassification::orderBy('name')->get();
        $ngTypes = NgType::orderBy('name')->get();

        $draftItems = CrushingTransaction::where('temp_ticket', $tempTicket)
            ->orderBy('id', 'desc')
            ->get();

        return view('production.index', compact(
            'lines',
            'parts',
            'ngClassifications',
            'ngTypes',
            'draftItems'
        ));
    }

    public function addDraftItem(Request $request)
    {
        $request->validate([
            'part_number' => 'required|string',
            'line' => 'required|string',
            'model' => 'required|string',
            'shift' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'jenis_ng' => 'nullable|string',
        ]);

        $tempTicket = $this->getTempTicket();
        $partMaster = Part::where('part_number', $request->part_number)
            ->where('line', $request->line)
            ->where('model', $request->model)
            ->first();

        $partName = $partMaster ? $partMaster->part_name : $request->input('part_name', 'Unknown Part');
        $price = $partMaster ? $partMaster->price : 0;

        CrushingTransaction::create([
            'temp_ticket' => $tempTicket,
            'line' => $request->line,
            'model' => $request->model,
            'part_number' => $request->part_number,
            'part_name' => $partName,
            'quantity' => $request->quantity,
            'jenis_ng' => $request->jenis_ng,
            'source_type' => $request->input('source_type', 'manual'),
            'price' => $price,
            'shift' => $request->shift,
            'validation_status' => 'Waiting',
        ]);

        return back()->with('success', 'Part ' . $request->part_number . ' ditambahkan ke draft.');
    }

    public function removeDraftItem($id)
    {
        $tempTicket = $this->getTempTicket();
        CrushingTransaction::where('id', $id)
            ->where('temp_ticket', $tempTicket)
            ->delete();

        return back()->with('success', 'Part dihapus dari draft.');
    }

    public function submitTicket(Request $request)
    {
        $tempTicket = $this->getTempTicket();
        $draftItems = CrushingTransaction::where('temp_ticket', $tempTicket)->get();

        if ($draftItems->isEmpty()) {
            return back()->with('error', 'Draft masih kosong. Pilih minimal satu part sebelum submit ticket.');
        }

        $firstItem = $draftItems->first();
        $user = Auth::user();

        // Format nomor tiket: CT-YYYYMMDD-HHMMSS-RAND
        $ticketNumber = 'CT-' . date('Ymd-His') . '-' . strtoupper(Str::random(3));

        DB::transaction(function () use ($ticketNumber, $firstItem, $draftItems, $user, $request) {
            $ticket = CrushingTicket::create([
                'ticket_number' => $ticketNumber,
                'line' => $firstItem->line,
                'shift' => $firstItem->shift,
                'status' => 'Pending Pulling',
                'operator_npk' => $user->npk,
                'operator_name' => $user->full_name ?? $user->username,
                'remarks' => $request->input('remarks'),
            ]);

            foreach ($draftItems as $item) {
                $item->update([
                    'ticket_id' => $ticket->id,
                    'temp_ticket' => null,
                ]);
            }

            ActivityLog::create([
                'ticket_id' => $ticket->id,
                'actor' => $user->username . ' (' . $user->npk . ')',
                'activity' => 'Tiket dibuat dengan ' . $draftItems->count() . ' item part (Status: Pending Pulling)',
            ]);
        });

        session()->forget('temp_ticket');

        return redirect()->route('production.detail', $ticketNumber)
            ->with('success', 'Tiket ' . $ticketNumber . ' berhasil dibuat!');
    }

    public function ticketDetail($ticketNumber)
    {
        $ticket = CrushingTicket::with(['transactions', 'activities'])
            ->where('ticket_number', $ticketNumber)
            ->firstOrFail();

        return view('production.detail', compact('ticket'));
    }
}