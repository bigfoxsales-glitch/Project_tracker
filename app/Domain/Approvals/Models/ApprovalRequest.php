<?php

namespace App\Domain\Approvals\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ApprovalRequest extends Model
{
    protected $guarded = ['id'];
    protected function casts(): array { return ['requested_at' => 'datetime', 'decided_at' => 'datetime']; }
    public function approvable(): MorphTo { return $this->morphTo(); }
    public function requestedBy(): BelongsTo { return $this->belongsTo(User::class, 'requested_by'); }
    public function approvedBy(): BelongsTo { return $this->belongsTo(User::class, 'approved_by'); }
}
