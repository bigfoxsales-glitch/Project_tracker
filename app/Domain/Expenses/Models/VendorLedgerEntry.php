<?php
namespace App\Domain\Expenses\Models;
use App\Domain\Projects\Models\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class VendorLedgerEntry extends Model { protected $guarded=['id']; protected function casts(): array { return ['entry_date'=>'date','amount'=>'decimal:2']; } public function vendor(): BelongsTo { return $this->belongsTo(Vendor::class); } public function project(): BelongsTo { return $this->belongsTo(Project::class); } public function expense(): BelongsTo { return $this->belongsTo(Expense::class); } }