<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBugReportRequest;
use App\Models\BugReport;

class InventoryController extends Controller
{
    public function index()
    {
        $misReportes = auth()->user()
            ? auth()->user()->bugReports()->latest()->get()
            : collect();

        return view('inventory.index', compact('misReportes'));
    }

    public function store(StoreBugReportRequest $request)
    {
        BugReport::create([
            'user_id' => auth()->id(),
            'reporter_name' => $request->validated('reporter_name'),
            'reporter_email' => $request->validated('reporter_email'),
            'reporter_phone' => $request->validated('reporter_phone'),
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
        ]);

        return back()->with('success', 'Reporte enviado. Gracias por ayudarnos a mejorar.');
    }
}