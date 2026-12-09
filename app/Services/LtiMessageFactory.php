<?php

namespace App\Services;

use Packback\Lti1p3\Factories\MessageFactory;
use Packback\Lti1p3\LtiException;

/**
 * Extends the base MessageFactory to handle direct JWT launches where the
 * OIDC initiation step is skipped (e.g. the IMS RI free tier sends the JWT
 * directly without a state parameter).
 */
class LtiMessageFactory extends MessageFactory
{
    protected function validateNonce(array $jwt, array $message): static
    {
        if (!isset($jwt['body']['nonce'])) {
            throw new LtiException(static::ERR_MISSING_NONCE);
        }

        $state = $message['state'] ?? null;

        if (!$this->cache->checkNonceIsValid($jwt['body']['nonce'], $state ?? '')) {
            throw new LtiException(static::ERR_INVALID_NONCE);
        }

        return $this;
    }
}
