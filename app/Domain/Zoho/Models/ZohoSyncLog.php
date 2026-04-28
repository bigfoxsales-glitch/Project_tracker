<?php

namespace App\Domain\Zoho\Models;

use App\Domain\Projects\Models\Project;
use App\Support\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZohoSyncLog extends Model
{
    use BelongsToBranch;
    public const UPDATED_AT = null;
    protected $guarded = ['id'];
    protected function casts(): array { return ['request_payload' => 'array', 'response_payload' => 'array', 'started_at' => 'datetime', 'completed_at' => 'datetime', 'created_at' => 'datetime']; }
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
}
