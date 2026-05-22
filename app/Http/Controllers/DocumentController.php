<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Subject;
use App\Models\Tag;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DocumentController extends Controller
{
    // auth middleware applied in routes/web.php

    // lists all documents with optional subject, file type or keyword filter
    public function index(Request $request)
    {
        $documents = $this->buildDocumentQuery($request)->paginate(18)->withQueryString();

        $subjects = Subject::cached();

        return view('documents.index', compact('documents', 'subjects'));
    }

    private function buildDocumentQuery(Request $request)
    {
        $query = Document::with(['user', 'subject', 'tags'])
            ->orderByDesc('created_at');

        if ($request->subject) {
            $query->whereHas('subject', fn ($q) => $q->where('slug', $request->subject));
        }
        if ($request->type) {
            $query->where('file_type', $request->type);
        }
        if ($request->search) {
            $query->where(fn ($q) => $q
                ->where('title',       'ilike', "%{$request->search}%")
                ->orWhere('description', 'ilike', "%{$request->search}%"));
        }

        return $query;
    }

    // shows the upload form
    public function create()
    {
        $subjects = Subject::cached();
        return view('documents.upload', compact('subjects'));
    }

    // uploads the file to Cloudinary then saves the document record
    public function store(Request $request, CloudinaryService $cloudinary)
    {
        $request->validate([
            'title'       => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'subject_id'  => ['nullable', 'exists:subjects,id'],
            'tags'        => ['nullable', 'string'],
            'file'        => ['required', 'file', 'max:51200',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,gif,mp4,zip'],
        ]);

        try {
            $uploaded = $cloudinary->upload($request->file('file'), 'synapse/documents');
        } catch (\Exception $e) {
            return back()->withErrors(['file' => 'Upload failed: ' . $e->getMessage()])->withInput();
        }

        $doc = Document::create([
            'user_id'              => Auth::id(),
            'subject_id'           => $request->subject_id,
            'title'                => $request->title,
            'description'          => $request->description,
            'file_url'             => $uploaded['url'],
            'cloudinary_public_id' => $uploaded['public_id'],
            'file_type'            => $uploaded['format'],
            'file_size'            => $uploaded['bytes'],
        ]);

        if ($request->filled('tags')) {
            $tagIds = collect(explode(',', $request->tags))
                ->map(fn ($t) => trim($t))
                ->filter()
                ->map(fn ($name) => Tag::findOrCreateByName($name)->id)
                ->toArray();
            $doc->tags()->sync($tagIds);
        }

        return redirect()->route('documents.show', $doc->id)
            ->with('success', 'Document uploaded successfully!');
    }

    // shows a single document detail page — does NOT count as a download
    public function show(Document $document)
    {
        $document->load(['user', 'subject', 'tags']);

        $userVote = Auth::check()
            ? $document->votes()->where('user_id', Auth::id())->value('value')
            : null;

        $isBookmarked = Auth::check()
            ? $document->bookmarks()->where('user_id', Auth::id())->exists()
            : false;

        // similar docs from the same subject (excluding this one), up to 4
        $similarDocuments = $document->subject_id
            ? Document::with(['user', 'subject'])
                ->where('subject_id', $document->subject_id)
                ->where('id', '!=', $document->id)
                ->orderByDesc('downloads')
                ->limit(4)
                ->get()
            : collect();

        return view('documents.show', compact('document', 'userVote', 'isBookmarked', 'similarDocuments'));
    }

    // proxy download — increments counter and streams the file with correct headers
    // avoids the .tmp issue caused by Cloudinary raw URLs lacking proper Content-Type
    public function download(Document $document)
    {
        $document->increment('downloads');

        $ext      = strtolower($document->file_type);
        $mimeMap  = [
            'pdf'  => 'application/pdf',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'ppt'  => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'xls'  => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'txt'  => 'text/plain',
            'zip'  => 'application/zip',
            'mp4'  => 'video/mp4',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
        ];
        $mime     = $mimeMap[$ext] ?? 'application/octet-stream';
        $filename = \Illuminate\Support\Str::slug($document->title) . '.' . $ext;

        // Stream the file through Laravel so we control Content-Disposition & Content-Type
        $fileContent = file_get_contents($document->file_url);

        return response($fileContent, 200, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length'      => strlen($fileContent),
        ]);
    }

    // deletes the document from the DB and removes the file from Cloudinary
    // if the Cloudinary delete fails we still remove the DB record so it doesn't become a ghost
    public function destroy(Document $document, CloudinaryService $cloudinary)
    {
        abort_unless(Auth::id() === $document->user_id, 403);

        if ($document->cloudinary_public_id) {
            try {
                $cloudinary->delete($document->cloudinary_public_id, 'raw');
            } catch (\Exception) {
                // intentionally swallow this — don't block the user if Cloudinary is down
            }
        }

        $document->delete();
        return redirect()->route('documents.index')->with('success', 'Document deleted.');
    }
}
