<?php
namespace App\Domain\Projects\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class DocumentCategory extends Model { protected $guarded=['id']; protected function casts(): array { return ['allowed_extensions'=>'array','is_active'=>'boolean']; } public function documents(): HasMany { return $this->hasMany(ProjectDocument::class); } }