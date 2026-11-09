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

        return view('monitoring.index', compact('tickets', 'lines'));
    }

    public function detail($ticketNumber)
    {
        $ticket = CrushingTicket::with(['transactions', 'activities', 'closingTicket.period'])
            ->where('ticket_number', $ticketNumber)
            ->firstOrFail();

        return view('monitoring.detail', compact('ticket'));
    }
}