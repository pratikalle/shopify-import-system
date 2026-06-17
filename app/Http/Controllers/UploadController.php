<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessCsvJob;
use App\Models\Upload;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function index()
    {
        return view('upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:5120'
        ]);

        $file = $request->file('csv_file');
        $path = $file->store('uploads');

        $upload = Upload::create([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'status' => 0
        ]);

        ProcessCsvJob::dispatch($upload->id);

        return redirect()
            ->back()
            ->with('success', 'CSV uploaded successfully');
    }
}