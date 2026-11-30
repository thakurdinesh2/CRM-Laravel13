<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\DocumentService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentController extends Controller
{
    public function __invoke(Document $document, DocumentService $documents): BinaryFileResponse
    {
        $path = $documents->absolutePath((string) $document->file_path);
        if ($path === null) {
            abort(404, 'That file is not available.');
        }
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $types = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'png' => 'image/png'];
        abort_unless(isset($types[$ext]), 404);
        $name = preg_replace('/[^A-Za-z0-9._-]+/', '_', (string) $document->original_name) ?: 'document.'.$ext;

        return response()->file($path, [
            'Content-Type' => $types[$ext],
            'Content-Disposition' => 'inline; filename="'.$name.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
