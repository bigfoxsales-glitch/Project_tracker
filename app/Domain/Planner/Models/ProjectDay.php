<?php
namespace App\Domain\Planner\Models;
use App\Domain\Projects\Models\Project;
use App\Support\Traits\TracksUserstamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
class ProjectDay extends Model { use SoftDeletes,TracksUserstamps; protected $guarded=['id']; protected function casts(): array { return ['plan_date'=>'date','completion_percent'=>'decimal:2','daily_expense_total'=>'decimal:2']; } public function project(): BelongsTo { return $this->belongsTo(Project::class); } }