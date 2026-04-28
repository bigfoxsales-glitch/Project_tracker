<?php
namespace App\Domain\DailyUpdates\Models;
use App\Domain\Expenses\Models\Expense;
use App\Domain\Planner\Models\ProjectDay;
use App\Domain\Projects\Models\Project;
use App\Domain\Projects\Models\ProjectDocument;
use App\Models\User;
use App\Support\Traits\TracksUserstamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class DailyUpdate extends Model { use SoftDeletes,TracksUserstamps; protected $guarded=['id']; protected function casts(): array { return ['update_date'=>'date','fuel_amount'=>'decimal:2','food_amount'=>'decimal:2','travel_amount'=>'decimal:2','misc_amount'=>'decimal:2','total_expense_amount'=>'decimal:2','latitude'=>'decimal:7','longitude'=>'decimal:7']; } public function project(): BelongsTo { return $this->belongsTo(Project::class); } public function projectDay(): BelongsTo { return $this->belongsTo(ProjectDay::class); } public function submittedBy(): BelongsTo { return $this->belongsTo(User::class,'submitted_by'); } public function expenses(): HasMany { return $this->hasMany(Expense::class); } public function documents(): HasMany { return $this->hasMany(ProjectDocument::class); } }