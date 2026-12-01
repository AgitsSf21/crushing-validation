<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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

    private function getCurrentTicketNumber()
    {
        if (!session()->has('current_ticket_number')) {
            $ticketNumber = 'CT-' . date('Ymd-His') . '-' . strtoupper(Str::random(3));
            session(['current_ticket_number' => $ticketNumber]);
        }
        return session('current_ticket_number');
    }

    public function index()
    {
        $tempTicket = $this->getTempTicket();
        $currentTicketNumber = $this->getCurrentTicketNumber();

        $lines = Part::select('line')->distinct()->orderBy('line')->pluck('line');
        $parts = Part::orderBy('line')->orderBy('model')->orderBy('part_name')->get();
        $ngClassifications = NgClassification::orderBy('name')->get();
        $ngTypes = NgType::orderBy('name')->get();

        $draftItems = CrushingTransaction::where('temp_ticket', $tempTicket)
            ->orderBy('id', 'asc')
            ->get();

        $processClasses = ['Reguler', 'SFG Outflow', 'Setting', 'Verifikasi'];
        $todayFormatted = Carbon::now()->isoFormat('D MMMM Y');
        $todayDate = Carbon::now()->format('d/m/Y');

        return view('production.index', compact(
            'lines',
            'parts',
            'ngClassifications',
            'ngTypes',
            'draftItems',
            'processClasses',
            'todayFormatted',
            'todayDate',
            'currentTicketNumber'
        ));
    }

    public function addDraftItem(Request $request)
    {
        $request->validate([
            'line' => 'required|string',
            'model' => 'required|string',
            'shift' => 'required|string',
            'process_class' => 'required|string|max:50',
            'jenis_ng' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'photo' => 'nullable|image|max:10240',
            'global_photo' => 'nullable|image|max:10240',
            'part_photos' => 'nullable|array',
            'part_photos.*' => 'nullable|image|max:10240',
        ], [
            'line.required' => 'Line produksi wajib dipilih.',
            'model.required' => 'Model wajib dipilih.',
            'shift.required' => 'Shift wajib dipilih.',
            'process_class.required' => 'Class / Klasifikasi NG wajib dipilih.',
        ]);

        $selectedParts = [];
        if ($request->filled('selected_parts_json')) {
            $decoded = json_decode($request->input('selected_parts_json'), true);
            if (is_array($decoded) && count($decoded) > 0) {
                $selectedParts = $decoded;
            }
        }

        // Fallback for single part if selected_parts_json is not provided
        if (empty($selectedParts) && $request->filled('part_number')) {
            $selectedParts[] = [
                'part_id' => $request->input('part_id'),
                'part_number' => $request->input('part_number'),
                'part_name' => $request->input('part_name'),
                'quantity' => (int) $request->input('quantity', 1),
                'jenis_ng' => $request->input('jenis_ng'),
            ];
        }

        if (empty($selectedParts)) {
            return back()->with('error', 'Silakan pilih minimal 1 part komponen terlebih dahulu.');
        }

        // Simpan foto keseluruhan jika diunggah untuk 1 model utuh
        $hasGlobalPhoto = $request->hasFile('global_photo');
        $globalPhotoPath = null;
        if ($hasGlobalPhoto) {
            $globalPhotoPath = $request->file('global_photo')->store('tickets/parts', 'public');
        }

        // Validasi Jenis NG dan Bukti Foto fisik wajib ada per part yang dipilih
        $missingPhotos = [];
        $missingNgTypes = [];
        foreach ($selectedParts as $sp) {
            $pId = $sp['part_id'] ?? null;
            $pNum = $sp['part_number'] ?? '';
            $hasPhoto = $hasGlobalPhoto
                     || ($pId && $request->hasFile("part_photos.{$pId}")) 
                     || ($pNum && $request->hasFile("part_photos.{$pNum}")) 
                     || $request->hasFile('photo');
            if (!$hasPhoto) {
                $missingPhotos[] = $pNum ?: ($sp['part_name'] ?? 'Part');
            }

            $itemNg = trim($sp['jenis_ng'] ?? '') ?: $request->input('jenis_ng');
            if (empty($itemNg)) {
                $missingNgTypes[] = $pNum ?: ($sp['part_name'] ?? 'Part');
            }
        }

        if (count($missingNgTypes) > 0) {
            return back()->withInput()->with('error', 'Jenis NG wajib dipilih untuk part: ' . implode(', ', array_slice($missingNgTypes, 0, 3)) . (count($missingNgTypes) > 3 ? ' dan part lainnya.' : '.'));
        }

        if (count($missingPhotos) > 0) {
            return back()->withInput()->with('error', 'Bukti foto fisik wajib diunggah untuk part: ' . implode(', ', array_slice($missingPhotos, 0, 3)) . (count($missingPhotos) > 3 ? ' dan part lainnya.' : '.'));
        }

        $tempTicket = $this->getTempTicket();

        $addedCount = 0;
        foreach ($selectedParts as $sp) {
            $pNum = trim($sp['part_number'] ?? '');
            if (!$pNum) continue;

            $pId = $sp['part_id'] ?? null;
            $qty = isset($sp['quantity']) && (int)$sp['quantity'] > 0 ? (int)$sp['quantity'] : 1;
            $itemJenisNg = trim($sp['jenis_ng'] ?? '') ?: $request->input('jenis_ng');

            // Upload dan simpan foto bukti fisik: prioritaskan foto spesifik part, fallback ke foto keseluruhan model
            $itemPhotoPath = null;
            if ($pId && $request->hasFile("part_photos.{$pId}")) {
                $itemPhotoPath = $request->file("part_photos.{$pId}")->store('tickets/parts', 'public');
            } elseif ($pNum && $request->hasFile("part_photos.{$pNum}")) {
                $itemPhotoPath = $request->file("part_photos.{$pNum}")->store('tickets/parts', 'public');
            } elseif ($globalPhotoPath) {
                $itemPhotoPath = $globalPhotoPath;
            } elseif ($request->hasFile('photo')) {
                $itemPhotoPath = $request->file('photo')->store('tickets/parts', 'public');
            }

            $partMaster = Part::where('part_number', $pNum)
                ->where('line', $request->line)
                ->where('model', $request->model)
                ->first();

            $partName = $partMaster ? $partMaster->part_name : ($sp['part_name'] ?? 'Unknown Part');
            $price = $partMaster ? $partMaster->price : 0;

            CrushingTransaction::create([
                'temp_ticket' => $tempTicket,
                'line' => $request->line,
                'model' => $request->model,
                'part_number' => $pNum,
                'part_name' => $partName,
                'quantity' => $qty,
                'uom' => $request->input('uom', 'Pcs') ?: 'Pcs',
                'jenis_ng' => $itemJenisNg,
                'description' => $request->input('description'),
                'source_type' => $request->input('source_type', 'manual'),
                'price' => $price,
                'shift' => $request->shift,
                'validation_status' => 'Waiting',
                'photo_path' => $itemPhotoPath,
            ]);
            $addedCount++;
        }

        session([
            'last_line' => $request->line,
            'last_shift' => $request->shift,
            'last_class' => $request->input('process_class', session('last_class', 'Reguler')),
        ]);

        return back()->with('success', $addedCount . ' komponen part berhasil ditambahkan ke draft.');
    }

    public function removeDraftItem($id)
    {
        $tempTicket = $this->getTempTicket();
        $item = CrushingTransaction::where('id', $id)
            ->where('temp_ticket', $tempTicket)
            ->first();

        if ($item) {
            if ($item->photo_path && Storage::disk('public')->exists($item->photo_path)) {
                Storage::disk('public')->delete($item->photo_path);
            }
            $item->delete();
        }

        return back()->with('success', 'Part dihapus dari draft.');
    }

    public function clearDraft()
    {
        $tempTicket = $this->getTempTicket();
        $items = CrushingTransaction::where('temp_ticket', $tempTicket)->get();

        foreach ($items as $item) {
            if ($item->photo_path && Storage::disk('public')->exists($item->photo_path)) {
                Storage::disk('public')->delete($item->photo_path);
            }
            $item->delete();
        }

        session()->forget(['last_line', 'last_shift', 'last_class', 'current_ticket_number']);

        return back()->with('success', 'Semua komponen draft berhasil dikosongkan.');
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

        // Format nomor tiket langsung dari session aktif
        $ticketNumber = session('current_ticket_number') ?: ('CT-' . date('Ymd-His') . '-' . strtoupper(Str::random(3)));
        $processClass = $request->input('process_class', session('last_class', null));

        DB::transaction(function () use ($ticketNumber, $firstItem, $draftItems, $user, $request, $processClass) {
            $ticket = CrushingTicket::create([
                'ticket_number' => $ticketNumber,
                'line' => $firstItem->line,
                'shift' => $firstItem->shift,
                'process_class' => $processClass ?: null,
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
                'activity' => 'Tiket dibuat dengan ' . $draftItems->count() . ' item part (Class: ' . $processClass . ', Status: Pending Pulling)',
            ]);
        });

        session()->forget(['temp_ticket', 'last_line', 'last_shift', 'last_class', 'current_ticket_number']);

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