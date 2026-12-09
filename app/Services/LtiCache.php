<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Packback\Lti1p3\Interfaces\ICache;

class LtiCache implements ICache
{
    private const LAUNCH_PREFIX = 'lti_launch_';
    private const NONCE_PREFIX = 'lti_nonce_';
    private const TOKEN_PREFIX = 'lti_token_';
    private const TTL = 3600;

    public function getLaunchData(string $key): ?array
    {
        return Cache::get(self::LAUNCH_PREFIX.$key);
    }

    public function cacheLaunchData(string $key, array $jwtBody): void
    {
        Cache::put(self::LAUNCH_PREFIX.$key, $jwtBody, self::TTL);
    }

    public function cacheNonce(string $nonce, string $state): void
    {
        Cache::put(self::NONCE_PREFIX.$nonce, $state, self::TTL);
    }

    public function checkNonceIsValid(string $nonce, string $state): bool
    {
        $cached = Cache::pull(self::NONCE_PREFIX.$nonce);

        // When state is empty the launch came in without OIDC initiation (e.g.
        // IMS RI free tier direct launch). Accept the nonce once and consume it
        // to prevent replays.
        if ($state === '') {
            if ($cached !== null) {
                return false;
            }
            Cache::put(self::NONCE_PREFIX.$nonce.'_used', true, self::TTL);
            return true;
        }

        return $cached !== null && $cached === $state;
    }

    public function cacheAccessToken(string $key, string $accessToken): void
    {
        Cache::put(self::TOKEN_PREFIX.$key, $accessToken, self::TTL);
    }

    public function getAccessToken(string $key): ?string
    {
        return Cache::get(self::TOKEN_PREFIX.$key);
    }

    public function clearAccessToken(string $key): void
    {
        Cache::forget(self::TOKEN_PREFIX.$key);
    }
}
