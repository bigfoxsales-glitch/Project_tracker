<?php

namespace App\Domain\Backups\Models;

use App\Models\User;
use App\Support\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Backup extends Model
{
    use BelongsToBranch;
    protected $guarded = ['id'];
    protected function casts(): array { return ['size_bytes' => 'integer', 'started_at' => 'datetime', 'completed_at' => 'datetime']; }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
