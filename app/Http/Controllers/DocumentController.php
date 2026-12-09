<?php

namespace App\Http\Controllers;

use App\Models\MutationDocument;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentController extends Controller
{
    use AuthorizesRequests;

    public function show(int $docId): BinaryFileResponse
    {
        $document = MutationDocument::query()
            ->with('mutationRequest')
            ->findOrFail($docId);

        $this->authorize('viewDocument', $document->mutationRequest);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        return response()->file(Storage::disk('local')->path($document->file_path));
    }
}
