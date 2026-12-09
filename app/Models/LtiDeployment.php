<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LtiDeployment extends Model
{
    protected $fillable = ['lti_registration_id', 'deployment_id'];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(LtiRegistration::class, 'lti_registration_id');
    }
}
