<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountingDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

/**
 * Private document vault (accounting module): ZIP uploads only, max 3 MB,
 * stored on the documents_private disk (never web-accessible), downloaded
 * through this authenticated controller.
 */
class DocumentController extends Controller
{
    private const DISK = 'documents_private';

    public function __construct()
    {
        abort_unless(config('app.accounting'), 404);
    }

    public function index(Request $request)
    {
        $documents = AccountingDocument::with('uploader')
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->orderByDesc('created_at')
            ->paginate(25);

        $categories = AccountingDocument::select('category')->distinct()->orderBy('category')->pluck('category');

        return view('admin.documents.index', compact('documents', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:60',
            'new_category' => 'nullable|string|max:60',
            'description' => 'nullable|string|max:1000',
            // Browser sends one ZIP per selected file as files[] (non-ZIP files
            // are zipped client-side). Legacy single `file`/`thumbnail` also accepted.
            'files' => 'nullable|array|max:50',
            'files.*' => 'file|max:3072', // 3072 KB = 3 MB per file
            'file' => 'nullable|file|max:3072',
            'thumbnails' => 'nullable|array',
            'thumbnails.*' => 'nullable|image|max:512',
            'thumbnail' => 'nullable|image|max:512',
        ]);

        $incoming = $request->hasFile('files')
            ? (array) $request->file('files')
            : ($request->hasFile('file') ? [$request->file('file')] : []);
        $incoming = array_values(array_filter($incoming));
        if (!$incoming) {
            return back()->withErrors(['file' => 'Please choose at least one file.'])->withInput();
        }

        $category = Str::slug(($data['new_category'] ?? '') ?: ($data['category'] ?? 'other')) ?: 'other';
        $created = 0;
        $errors = [];

        foreach ($incoming as $i => $file) {
            $original = $file->getClientOriginalName();
            if (strtolower($file->getClientOriginalExtension()) !== 'zip') {
                $errors[] = $original . ': only ZIP files are stored (non-ZIP files are zipped in the browser).';
                continue;
            }
            $entries = $this->zipEntries($file->getRealPath());
            if ($entries === null) {
                $errors[] = $original . ': not a valid ZIP archive.';
                continue;
            }

            $storedName = Str::uuid() . '.zip';
            Storage::disk(self::DISK)->putFileAs($category, $file, $storedName);

            $thumbnailPath = null;
            $thumbFile = $request->file('thumbnails.' . $i) ?: ($i === 0 ? $request->file('thumbnail') : null);
            if ($thumbFile) {
                $thumbnailPath = 'thumbs/' . Str::uuid() . '.jpg';
                Storage::disk(self::DISK)->putFileAs('thumbs', $thumbFile, basename($thumbnailPath));
            }

            $baseTitle = trim((string) ($data['title'] ?? ''));
            $title = $baseTitle !== '' ? $baseTitle : pathinfo($original, PATHINFO_FILENAME);
            if (count($incoming) > 1 && $baseTitle !== '') {
                $title .= ' (' . $original . ')';
            }

            AccountingDocument::create([
                'title' => $title,
                'category' => $category,
                'original_name' => $original,
                'stored_path' => $category . '/' . $storedName,
                'mime' => $file->getMimeType(),
                'size_bytes' => $file->getSize(),
                'zip_entries' => array_slice($entries, 0, 200),
                'thumbnail_path' => $thumbnailPath,
                'description' => $data['description'] ?? null,
                'uploaded_by' => $request->user()->id,
            ]);
            $created++;
        }

        if ($created === 0) {
            return back()->withErrors(['file' => implode(' ', $errors) ?: 'No files could be stored.'])->withInput();
        }

        $redirect = redirect()->route('admin.documents.index', ['category' => $category])
            ->with('message', $created . ' document(s) stored safely in the vault.');

        return $errors ? $redirect->with('error', implode(' ', $errors)) : $redirect;
    }

    public function thumbnail(AccountingDocument $document)
    {
        if (!$document->thumbnail_path || !Storage::disk(self::DISK)->exists($document->thumbnail_path)) {
            abort(404, 'No thumbnail for this document.');
        }
        return Storage::disk(self::DISK)->response($document->thumbnail_path);
    }

    public function download(AccountingDocument $document)
    {
        if (!Storage::disk(self::DISK)->exists($document->stored_path)) {
            abort(404, 'Stored file is missing.');
        }
        return Storage::disk(self::DISK)->download($document->stored_path, $document->original_name);
    }

    public function destroy(AccountingDocument $document)
    {
        Storage::disk(self::DISK)->delete($document->stored_path);
        if ($document->thumbnail_path) {
            Storage::disk(self::DISK)->delete($document->thumbnail_path);
        }
        $document->delete();

        return redirect()->route('admin.documents.index')->with('message', 'Document deleted from the vault.');
    }

    /** @return string[]|null entry names, or null when not a readable ZIP */
    private function zipEntries(string $path): ?array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return null;
        }
        $names = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $names[] = $zip->getNameIndex($i);
        }
        $zip->close();
        return $names;
    }
}
