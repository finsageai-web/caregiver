<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\DocumentStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Http\Resources\DocumentTypeResource;
use App\Models\Document;
use App\Models\DocumentType;
use App\Services\DocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DocumentController extends Controller
{
    public function __construct(private DocumentService $documents) {}

    public function types(): AnonymousResourceCollection
    {
        return DocumentTypeResource::collection(
            DocumentType::where('is_active', true)->orderBy('position')->get()
        );
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        return DocumentResource::collection(
            $request->user()->caregiverProfile->documents()->with('type')->latest('id')->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $cfg = config('caregiver.documents');
        $data = $request->validate([
            'type' => ['required', Rule::exists('document_types', 'code')->where('is_active', true)],
            'file' => ['required', 'file', 'max:'.$cfg['max_kb'], 'mimes:'.implode(',', $cfg['mimes'])],
            'document_number' => ['nullable', 'string', 'max:40'],
            'issued_on' => ['nullable', 'date', 'before_or_equal:today'],
            'expires_on' => ['nullable', 'date', 'after:today'],
        ]);

        $type = DocumentType::where('code', $data['type'])->firstOrFail();
        $document = $this->documents->upload($request->user()->caregiverProfile, $type, $request->file('file'), $data);

        return (new DocumentResource($document->load('type')))->response()->setStatusCode(201);
    }

    /** Short-lived link to view the caregiver's own document. */
    public function link(Request $request, Document $document): JsonResponse
    {
        $this->authorizeOwner($request, $document);

        return response()->json([
            'url' => $this->documents->linkFor($document, $request->user()),
            'expires_in' => config('caregiver.documents.link_minutes') * 60,
        ]);
    }

    public function destroy(Request $request, Document $document): JsonResponse
    {
        $this->authorizeOwner($request, $document);
        if ($document->status !== DocumentStatus::Pending) {
            throw ValidationException::withMessages(['document' => __('caregiver.document_locked')]);
        }

        Storage::disk($document->disk)->delete($document->path);
        $document->delete();

        return response()->json(null, 204);
    }

    private function authorizeOwner(Request $request, Document $document): void
    {
        abort_unless($document->caregiver_profile_id === $request->user()->caregiverProfile->id, 404);
    }
}
