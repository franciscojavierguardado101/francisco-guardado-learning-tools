<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LtiRegistration extends Model
{
    protected $fillable = [
        'issuer',
        'client_id',
        'key_set_url',
        'auth_token_url',
        'auth_login_url',
        'auth_server',
        'tool_private_key',
    ];

    protected $hidden = ['tool_private_key'];

    public function deployments(): HasMany
    {
        return $this->hasMany(LtiDeployment::class);
    }
}
