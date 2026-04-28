<?php
namespace App\Support\Traits;
use App\Domain\Branches\Models\Branch;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
trait BelongsToBranch { public function branch(): BelongsTo { return $this->belongsTo(Branch::class); } public function scopeForBranch($query, $branchId) { return $branchId ? $query->where('branch_id', $branchId) : $query; } }