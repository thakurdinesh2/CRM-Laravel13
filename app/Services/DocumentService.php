<?php

namespace App\Services;

use App\Models\Document;
use App\Support\Office;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DocumentService
{
    public function save(int $candidateId, string $type, string $status, ?string $expiry, string $notes, ?UploadedFile $file): ?string
    {
        if (! isset(Office::documentTypes()[$type]) || ! isset(Office::documentStatuses()[$status])) {
            return 'That document could not be saved.';
        }
        if ($expiry !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiry) !== 1) {
            return 'Expiry date is not valid.';
        }
        $notes = mb_substr(trim($notes), 0, 255);
        $upload = $this->accept($candidateId, $type, $file);
        if ($upload['error'] !== null) {
            return $upload['error'];
        }

        $existing = Document::query()->where('candidate_id', $candidateId)->where('doc_type', $type)->first();
        $stored = (string) ($existing->file_path ?? '');
        if ($stored === '' && $upload['path'] === null) {
            return 'Choose a PDF, JPG, or PNG before saving.';
        }
        if ($upload['path'] !== null && $status === 'missing') {
            $status = 'received';
        }

        try {
            DB::transaction(function () use ($candidateId, $type, $status, $expiry, $notes, $upload, $existing) {
                $locked = Document::query()
                    ->where('candidate_id', $candidateId)
                    ->where('doc_type', $type)
                    ->lockForUpdate()
                    ->first();
                if ($locked === null) {
                    Document::query()->create([
                        'candidate_id' => $candidateId,
                        'doc_type' => $type,
                        'status' => $status,
                        'expiry_date' => $expiry,
                        'file_path' => $upload['path'],
                        'original_name' => $upload['name'],
                        'notes' => $notes,
                    ]);
                } elseif ($upload['path'] === null) {
                    $locked->update([
                        'status' => $status,
                        'expiry_date' => $expiry,
                        'notes' => $notes,
                    ]);
                } else {
                    $locked->update([
                        'status' => $status,
                        'expiry_date' => $expiry,
                        'file_path' => $upload['path'],
                        'original_name' => $upload['name'],
                        'notes' => $notes,
                    ]);
                }
            });
        } catch (Throwable) {
            if ($upload['path'] !== null) {
                $this->delete($upload['path']);
            }

            return 'That document could not be saved.';
        }

        if ($upload['path'] !== null && $stored !== '' && $stored !== $upload['path']) {
            $this->delete($stored);
        }

        return null;
    }

    public function absolutePath(string $relative): ?string
    {
        if (! $this->safe($relative)) {
            return null;
        }
        $root = realpath(Storage::disk('office')->path(''));
        $full = realpath(Storage::disk('office')->path($relative));
        if ($root === false || $full === false || ! is_file($full)) {
            return null;
        }
        $rootNorm = strtolower(str_replace('\\', '/', $root));
        $fullNorm = strtolower(str_replace('\\', '/', $full));
        if (! str_starts_with($fullNorm, $rootNorm.'/')) {
            return null;
        }

        return $full;
    }

    /**
     * @return array{error: ?string, path: ?string, name: ?string}
     */
    private function accept(int $candidateId, string $type, ?UploadedFile $file): array
    {
        if ($file === null) {
            return ['error' => null, 'path' => null, 'name' => null];
        }
        if (! $file->isValid()) {
            return ['error' => 'The file did not upload. Keep it under 5 MB.', 'path' => null, 'name' => null];
        }
        if ($file->getSize() > 5 * 1024 * 1024) {
            return ['error' => 'Files must be 5 MB or smaller.', 'path' => null, 'name' => null];
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getPathname());
        $extensions = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (! is_string($mime) || ! isset($extensions[$mime])) {
            return ['error' => 'Upload a PDF, JPG, or PNG.', 'path' => null, 'name' => null];
        }
        $stored = $type.'_'.bin2hex(random_bytes(8)).'.'.$extensions[$mime];
        $relative = $candidateId.'/'.$stored;
        if (! $this->safe($relative)) {
            return ['error' => 'The file could not be saved.', 'path' => null, 'name' => null];
        }
        Storage::disk('office')->putFileAs((string) $candidateId, $file, $stored);

        return ['error' => null, 'path' => $relative, 'name' => mb_substr($file->getClientOriginalName(), 0, 180)];
    }

    private function safe(string $path): bool
    {
        return preg_match(
            '#^\d+/(passport|photo|medical|pcc|offer|contract|visa|insurance)_[a-f0-9]{16}\.(pdf|jpg|png)$#',
            $path
        ) === 1;
    }

    private function delete(string $relative): void
    {
        if ($this->safe($relative) && Storage::disk('office')->exists($relative)) {
            Storage::disk('office')->delete($relative);
        }
    }
}
