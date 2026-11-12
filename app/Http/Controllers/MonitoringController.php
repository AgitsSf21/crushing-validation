<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CrushingTicket;
use App\Models\Part;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $query = CrushingTicket::with(['transactions', 'activities']);

        $search = $request->input('ticket_number', $request->input('search'));
        if (!empty($search)) {
            $search = trim($search);
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhereHas('transactions', function ($tq) use ($search) {
                      $tq->where('part_number', 'like', "%{$search}%")
                         ->orWhere('part_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('line')) {
            $query->where('line', $request->line);
        }

        if ($request->filled('shift')) {
            $query->where('shift', $request->shift);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(25);
        $lines = Part::select('line')->distinct()->orderBy('line')->pluck('line');

        $hasFilter = !empty($search) || $request->filled('status') || $request->filled('line') || $request->filled('shift') || $request->filled('date_from') || $request->filled('date_to');

        if ($request->ajax()) {
            return response()->json([
                'html' => view('monitoring.partials.table', compact('tickets'))->render(),
                'total' => $tickets->total(),
                'has_filter' => $hasFilter,
            ]);
        }

        return view('monitoring.index', compact('tickets', 'lines', 'hasFilter'));
    }

    public function detail($ticketNumber)
    {
        $ticket = CrushingTicket::with(['transactions', 'activities', 'closingTicket.period'])
            ->where('ticket_number', $ticketNumber)
            ->firstOrFail();

        return view('monitoring.detail', compact('ticket'));
    }
}