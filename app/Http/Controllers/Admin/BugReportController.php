<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BugReport;
use Illuminate\Http\Request;

class BugReportController extends Controller
{
    public function index(Request $request)
    {
        $query = BugReport::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $reportes = $query->paginate(15)->appends($request->query());

        return view('admin.bug-reports.index', compact('reportes'));
    }

    public function create()
    {
        return view('admin.bug-reports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reporter_name' => ['required', 'string', 'max:150'],
            'reporter_email' => ['required', 'email', 'max:150'],
            'reporter_phone' => ['nullable', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'status' => ['required', 'in:open,reviewed,closed'],
        ]);

        BugReport::create($validated);

        return redirect()->route('admin.bug-reports.index')->with('success', 'Reporte creado correctamente.');
    }

    public function show(BugReport $bugReport)
    {
        return view('admin.bug-reports.show', ['reporte' => $bugReport]);
    }

    public function update(Request $request, BugReport $bugReport)
    {
        $request->validate([
            'status' => ['required', 'in:open,reviewed,closed'],
        ]);

        $bugReport->update(['status' => $request->status]);

        return back()->with('success', 'Estado del reporte actualizado.');
    }

    public function destroy(BugReport $bugReport)
    {
        $bugReport->delete();

        return redirect()->route('admin.bug-reports.index')->with('success', 'Reporte eliminado.');
    }
}