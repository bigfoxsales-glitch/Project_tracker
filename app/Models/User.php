<?php
namespace App\Models;
use App\Domain\Branches\Models\Branch;
use App\Domain\DailyUpdates\Models\DailyUpdate;
use App\Domain\Expenses\Models\Expense;
use App\Domain\Notifications\Models\NotificationPreference;
use App\Domain\Projects\Models\Project;
use App\Support\Traits\TracksUserstamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable { use HasFactory,Notifiable,SoftDeletes,TracksUserstamps; protected $guarded=['id']; protected $hidden=['password','remember_token']; protected function casts(): array { return ['email_verified_at'=>'datetime','last_login_at'=>'datetime','is_active'=>'boolean','password'=>'hashed']; } public function branch(): BelongsTo { return $this->belongsTo(Branch::class); } public function role(): BelongsTo { return $this->belongsTo(Role::class); } public function managedProjects(): HasMany { return $this->hasMany(Project::class,'manager_id'); } public function dailyUpdates(): HasMany { return $this->hasMany(DailyUpdate::class,'submitted_by'); } public function submittedExpenses(): HasMany { return $this->hasMany(Expense::class,'submitted_by'); } public function approvedExpenses(): HasMany { return $this->hasMany(Expense::class,'approved_by'); } public function notificationPreference(): HasOne { return $this->hasOne(NotificationPreference::class); } public function hasRole(string $slug): bool { return $this->role?->slug === $slug; } public function hasPermission(string $slug): bool { return $this->role?->permissions()->where('slug',$slug)->exists() ?? false; } public function scopeActive($q){ return $q->where('is_active',true); } }