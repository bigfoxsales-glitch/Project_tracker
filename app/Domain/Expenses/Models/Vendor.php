<?php
namespace App\Domain\Expenses\Models;
use App\Support\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class Vendor extends Model { use BelongsToBranch,SoftDeletes; protected $guarded=['id']; protected function casts(): array { return ['opening_balance'=>'decimal:2']; } public function expenses(): HasMany { return $this->hasMany(Expense::class); } public function ledgerEntries(): HasMany { return $this->hasMany(VendorLedgerEntry::class); } }