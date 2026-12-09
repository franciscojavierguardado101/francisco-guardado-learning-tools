<?php

namespace App\Services;

use Illuminate\Support\Facades\Cookie;
use Packback\Lti1p3\Interfaces\ICookie;

class LtiCookie implements ICookie
{
    public function getCookie(string $name): ?string
    {
        return request()->cookie($name);
    }

    public function setCookie(string $name, string $value, int $exp = 3600, array $options = []): void
    {
        $secure = $options['secure'] ?? true;
        $sameSite = $options['samesite'] ?? 'None';

        Cookie::queue(Cookie::make($name, $value, $exp / 60, '/', null, $secure, true, false, $sameSite));
    }
}
