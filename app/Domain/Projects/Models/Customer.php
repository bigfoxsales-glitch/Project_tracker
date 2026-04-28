<?php

namespace App\Domain\Projects\Models;

use App\Support\Traits\BelongsToBranch;
use App\Support\Traits\TracksUserstamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use BelongsToBranch;
    use SoftDeletes;
    use TracksUserstamps;

    protected $guarded = ['id'];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
