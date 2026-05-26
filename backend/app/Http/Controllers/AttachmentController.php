<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AttachmentController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|max:51200'
        ]);

        $file = $request->file('file');

        $path = $file->store('attachments');

        return response()->json([
            'message' => 'Uploaded successfully',
            'path' => $path
        ]);
    }
}