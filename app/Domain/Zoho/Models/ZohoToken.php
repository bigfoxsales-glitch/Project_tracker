<?php

namespace App\Domain\Zoho\Models;

use Illuminate\Database\Eloquent\Model;

class ZohoToken extends Model
{
    protected $guarded = ['id'];
    protected function casts(): array { return ['access_token' => 'encrypted', 'refresh_token' => 'encrypted', 'expires_at' => 'datetime', 'scopes' => 'array']; }
}
