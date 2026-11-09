<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Part;

class MasterPartController extends Controller
{
    public function index(Request $request)
    {
        $query = Part::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('part_number', 'like', "%$s%")
                  ->orWhere('part_name', 'like', "%$s%")
                  ->orWhere('model', 'like', "%$s%")
                  ->orWhere('line', 'like', "%$s%");
            });
        }

        if ($request->filled('line')) {
            $query->where('line', $request->line);
        }

        $parts = $query->orderBy('line')->orderBy('model')->orderBy('part_name')->paginate(20);
        $lines = Part::select('line')->distinct()->orderBy('line')->pluck('line');

        return view('master_part.index', compact('parts', 'lines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'line' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'part_number' => 'required|string|max:50',
            'part_name' => 'required|string|max:150',
            'qty_child' => 'required|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'return_location' => 'nullable|string|max:100',
        ]);

        Part::updateOrCreate(
            [
                'line' => $request->line,
                'model' => $request->model,
                'part_number' => $request->part_number,
            ],
            [
                'part_name' => $request->part_name,
                'sku' => $request->sku,
                'qty_child' => $request->qty_child,
                'price' => $request->price ?? 0,
                'return_location' => $request->return_location,
            ]
        );

        return back()->with('success', 'Master Part ' . $request->part_number . ' berhasil disimpan.');
    }
}