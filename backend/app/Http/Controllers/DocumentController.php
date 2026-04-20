<?php

namespace App\Http\Controllers;

// use App\Jobs\ProcessDocumentJob;

use App\Jobs\ProcessDocumentJob;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function upload(Request $request)
    {
        if (!$request->hasFile('file')) {
            return response()->json(['message' => 'No file uploaded'], 400);
        }

        $file = $request->file('file');

        $path = $file->store('documents');

        $doc = Document::create([
            'user_id' => 1, // Replace with actual user ID
            'name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'status' => 'processing'
        ]);

        ProcessDocumentJob::dispatch($doc);

        return response()->json(['message' => 'Uploaded']);
    }
}
