<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ImportReport;
use App\Jobs\ImportOrdersJob;

class OrderImportController extends Controller
{
    public function create()
    {
        $reports = ImportReport::latest()->paginate(10);

        return view('import', compact('reports'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv'
        ]);

        $file = $request->file('csv_file');
        $path = $file->store('imports');

        // without header count
        $totalRows = count(file($file)) - 1;

        $report = ImportReport::create([
            'file_name' => $file->getClientOriginalName(),
            'total_rows' => $totalRows,
        ]);

        ImportOrdersJob::dispatch($path, $report->id);

        return back()->with('success', 'Import started successfully.');
    }
}
