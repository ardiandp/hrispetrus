<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Models\Document;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DocumentController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const TEXTUAL_EXTENSIONS = ['txt', 'csv', 'md'];

    public function index(Request $request): View
    {
        $documents = Document::with(['uploader:id,name', 'accessRole:id,name'])
            ->orderByDesc('updated_at')
            ->paginate(15);

        $roles = Role::orderBy('name')->get();

        return view('hr-documents.index', ['documents' => $documents, 'roles' => $roles]);
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $file = $request->file('file');
        $path = $file->store('documents', 'local');
        $extension = strtolower($file->getClientOriginalExtension());

        $content = in_array($extension, self::TEXTUAL_EXTENSIONS, true)
            ? Storage::disk('local')->get($path)
            : null;

        Document::create([
            'title' => $request->input('title'),
            'category' => $request->input('category') ?? 'Dokumen',
            'file_path' => $path,
            'content_text' => $content,
            'access_role_id' => $request->input('access_role_id'),
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()->route('hr-documents.index')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function destroy(Request $request, Document $document): RedirectResponse
    {
        Storage::disk('local')->delete($document->file_path);
        $document->delete();

        return redirect()->route('hr-documents.index')->with('success', 'Dokumen berhasil dihapus.');
    }
}
