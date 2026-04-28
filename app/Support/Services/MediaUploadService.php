<?php

namespace App\Support\Services;

use App\Domain\Projects\Models\DocumentCategory;
use App\Domain\Projects\Models\Project;
use App\Domain\Projects\Models\ProjectDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MediaUploadService
{
    public function uploadProjectDocument(Project $project, UploadedFile $file, User $actor, ?DocumentCategory $category = null, ?int $dailyUpdateId = null): ProjectDocument
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $storedName = Str::uuid().'.'.$extension;
        $path = $file->storeAs('project-documents/'.$project->id.'/'.now()->format('Y/m'), $storedName);
        return ProjectDocument::create([
            'project_id' => $project->id,
            'daily_update_id' => $dailyUpdateId,
            'document_category_id' => $category?->id,
            'uploaded_by' => $actor->id,
            'original_name' => $file->getClientOriginalName(),
            'stored_name' => $storedName,
            'disk' => config('filesystems.default'),
            'path' => $path,
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'extension' => $extension,
            'size_bytes' => $file->getSize() ?: 0,
            'created_by' => $actor->id,
            'updated_by' => $actor->id,
        ]);
    }
}
