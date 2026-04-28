<?php
namespace App\Domain\Expenses\Models;
use App\Domain\DailyUpdates\Models\DailyUpdate;
use App\Domain\Projects\Models\Project;
use App\Models\User;
use App\Support\Traits\BelongsToBranch;
use App\Support\Traits\TracksUserstamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
class Expense extends Model { use BelongsToBranch,SoftDeletes,TracksUserstamps; protected $guarded=['id']; protected function casts(): array { return ['expense_date'=>'date','amount'=>'decimal:2','tax_amount'=>'decimal:2','total_amount'=>'decimal:2','approved_at'=>'datetime']; } public function project(): BelongsTo { return $this->belongsTo(Project::class); } public function dailyUpdate(): BelongsTo { return $this->belongsTo(DailyUpdate::class); } public function category(): BelongsTo { return $this->belongsTo(ExpenseCategory::class,'expense_category_id'); } public function vendor(): BelongsTo { return $this->belongsTo(Vendor::class); } public function submittedBy(): BelongsTo { return $this->belongsTo(User::class,'submitted_by'); } public function approvedBy(): BelongsTo { return $this->belongsTo(User::class,'approved_by'); } public function scopeApproved($q){ return $q->where('approval_status','approved'); } public function scopePending($q){ return $q->where('approval_status','pending'); } }