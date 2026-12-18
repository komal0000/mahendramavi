<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TinyMceImageController extends Controller
{
    /**
     * Handle TinyMCE inline image uploads.
     * The route is protected by auth + role + audit; the RejectMaliciousUploads
     * middleware (web group) has already validated the file before we get here.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,gif,webp,bmp|max:5120',
        ]);

        $path = $request->file('file')->store('uploads/tinymce');

        Log::info('TinyMCE image uploaded', [
            'user_id' => $request->user()?->id,
            'path' => $path,
        ]);

        return response()->json([
            'location' => asset($path),
        ]);
    }
}
