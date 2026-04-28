<?php
namespace App\Domain\Projects\Models;
use App\Domain\DailyUpdates\Models\DailyUpdate;
use App\Models\User;
use App\Support\Traits\TracksUserstamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
class ProjectDocument extends Model { use SoftDeletes,TracksUserstamps; protected $guarded=['id']; protected function casts(): array { return ['is_public'=>'boolean','size_bytes'=>'integer']; } public function project(): BelongsTo { return $this->belongsTo(Project::class); } public function dailyUpdate(): BelongsTo { return $this->belongsTo(DailyUpdate::class); } public function category(): BelongsTo { return $this->belongsTo(DocumentCategory::class,'document_category_id'); } public function uploadedBy(): BelongsTo { return $this->belongsTo(User::class,'uploaded_by'); } }