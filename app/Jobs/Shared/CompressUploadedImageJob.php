<?php

namespace App\Jobs\Shared;

use App\Domain\Projects\Models\ProjectDocument;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class CompressUploadedImageJob implements ShouldQueue
{
    use Queueable;
    public function __construct(public int $documentId) {}

    public function handle(): void
    {
        $document = ProjectDocument::find($this->documentId);
        if (! $document || ! in_array($document->extension, ['jpg', 'jpeg', 'png', 'webp'], true)) return;

        $disk = Storage::disk($document->disk);
        if (! method_exists($disk, 'path') || ! $disk->exists($document->path)) return;

        $path = $disk->path($document->path);
        $image = match ($document->extension) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png' => @imagecreatefrompng($path),
            'webp' => @imagecreatefromwebp($path),
            default => false,
        };
        if (! $image) return;

        $newPath = preg_replace('/\.[^.]+$/', '.webp', $path);
        imagepalettetotruecolor($image);
        imagewebp($image, $newPath, 82);
        imagedestroy($image);

        $relative = preg_replace('/\.[^.]+$/', '.webp', $document->path);
        if ($relative !== $document->path) $disk->delete($document->path);

        $document->update([
            'path' => $relative,
            'stored_name' => basename($relative),
            'extension' => 'webp',
            'mime_type' => 'image/webp',
            'size_bytes' => $disk->size($relative),
        ]);
    }
}
