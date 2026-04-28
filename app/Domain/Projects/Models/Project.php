<?php
namespace App\Domain\Projects\Models;
use App\Domain\AuditLogs\Models\ActivityFeedItem;
use App\Domain\DailyUpdates\Models\DailyUpdate;
use App\Domain\Expenses\Models\Expense;
use App\Domain\Planner\Models\ProjectDay;
use App\Models\User;
use App\Support\Traits\BelongsToBranch;
use App\Support\Traits\TracksUserstamps;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class Project extends Model { use BelongsToBranch,SoftDeletes,TracksUserstamps; protected $guarded=['id']; protected function casts(): array { return ['so_value'=>'decimal:2','budget_limit'=>'decimal:2','approved_expense_total'=>'decimal:2','pending_expense_total'=>'decimal:2','progress_percent'=>'decimal:2','start_date'=>'date','target_date'=>'date','completed_at'=>'datetime','last_updated_at'=>'datetime','close_requested_at'=>'datetime','closed_at'=>'datetime']; } protected function remainingBudget(): Attribute { return Attribute::get(fn()=>round((float)$this->budget_limit-(float)$this->approved_expense_total,2)); } protected function profitEstimate(): Attribute { return Attribute::get(fn()=>round((float)$this->so_value-(float)$this->approved_expense_total,2)); } public function customer(): BelongsTo { return $this->belongsTo(Customer::class); } public function manager(): BelongsTo { return $this->belongsTo(User::class,'manager_id'); } public function days(): HasMany { return $this->hasMany(ProjectDay::class); } public function dailyUpdates(): HasMany { return $this->hasMany(DailyUpdate::class); } public function expenses(): HasMany { return $this->hasMany(Expense::class); } public function documents(): HasMany { return $this->hasMany(ProjectDocument::class); } public function milestones(): HasMany { return $this->hasMany(Milestone::class); } public function risks(): HasMany { return $this->hasMany(Risk::class); } public function comments(): HasMany { return $this->hasMany(Comment::class); } public function activityFeedItems(): HasMany { return $this->hasMany(ActivityFeedItem::class); } public function approvalRequests(): MorphMany { return $this->morphMany(\App\Domain\Approvals\Models\ApprovalRequest::class,'approvable'); } public function pendingApprovalRequests(): MorphMany { return $this->approvalRequests()->where('status','pending'); } public function scopeActive($q){ return $q->where('status','active'); } public function scopeDelayed($q){ return $q->where('delay_days','>',0); } public function scopeOverdue($q){ return $q->whereDate('target_date','<',now()->toDateString())->whereNull('completed_at'); } public function scopePriorityOrder($q){ return $q->orderByRaw("CASE priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'normal' THEN 3 ELSE 4 END"); } }