<?php

namespace App\Domain\Notifications\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    protected $guarded = ['id'];
    protected function casts(): array { return ['email_enabled'=>'boolean','whatsapp_enabled'=>'boolean','in_app_enabled'=>'boolean','missing_update_alerts'=>'boolean','delay_alerts'=>'boolean','budget_alerts'=>'boolean','sla_alerts'=>'boolean']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
