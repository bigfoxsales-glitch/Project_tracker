<?php
namespace App\Domain\Expenses\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class ExpenseCategory extends Model { protected $guarded=['id']; protected function casts(): array { return ['is_active'=>'boolean']; } public function expenses(): HasMany { return $this->hasMany(Expense::class); } public function scopeActive($q){ return $q->where('is_active',true)->orderBy('sort_order'); } }