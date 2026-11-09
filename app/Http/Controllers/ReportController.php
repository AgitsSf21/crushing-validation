<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CrushingTicket;
use App\Models\CrushingTransaction;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function exportCsv(Request $request)
    {
        $query = CrushingTransaction::with('ticket');

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('shift')) {
            $query->where('shift', $request->shift);
        }

        $items = $query->orderBy('created_at', 'desc')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="Crushing_Report_SFG_' . date('Ymd_His') . '.csv"',
        ];

        $callback = function () use ($items) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'No', 'Ticket Number', 'Tanggal', 'Line', 'Model',
                'Part Number', 'Part Name', 'Qty', 'Price (Rp)',
                'Subtotal (Rp)', 'Jenis NG', 'Shift', 'Operator',
                'Status Validasi', 'Status Ticket', 'No. MARIS'
            ]);

            $no = 1;
            foreach ($items as $item) {
                $ticket = $item->ticket;
                fputcsv($file, [
                    $no++,
                    $ticket ? $ticket->ticket_number : '-',
                    $item->created_at->format('Y-m-d H:i'),
                    $item->line,
                    $item->model,
                    $item->part_number,
                    $item->part_name,
                    $item->quantity,
                    $item->price,
                    $item->quantity * ($item->price ?? 0),
                    $item->jenis_ng ?? '-',
                    $item->shift,
                    $ticket ? $ticket->operator_name : '-',
                    $item->validation_status,
                    $ticket ? $ticket->status : '-',
                    $ticket ? $ticket->maris_transaction_number : '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}