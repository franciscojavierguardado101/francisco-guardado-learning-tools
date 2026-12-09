<?php

namespace App\Http\Controllers\Lti;

use App\Http\Controllers\Controller;
use App\Services\LtiCache;
use App\Services\LtiCookie;
use App\Services\LtiDatabase;
use Illuminate\Http\Request;
use Packback\Lti1p3\LtiMessageLaunch;
use Packback\Lti1p3\LtiOidcLogin;
use Packback\Lti1p3\LtiServiceConnector;

class LtiController extends Controller
{
    public function __construct(
        private readonly LtiDatabase $db,
        private readonly LtiCache $cache,
        private readonly LtiCookie $cookie,
    ) {}

    /**
     * Step 1 of LTI 1.3 launch: OIDC login initiation.
     * Platform POSTs here first; we validate and redirect back.
     */
    public function login(Request $request)
    {
        $launch = LtiOidcLogin::new($this->db, $this->cache, $this->cookie);

        $redirectUrl = route('lti.launch');

        return $launch->doOidcLoginRedirect($redirectUrl, $request->all())
            ->doRedirect();
    }

    /**
     * Step 2: Platform redirects here with signed JWT.
     * We validate the JWT and display the tool content.
     */
    public function launch(Request $request)
    {
        $launch = LtiMessageLaunch::new($this->db, $this->cache, $this->cookie)
            ->validate($request->all());

        $launchData = [
            'user'       => $launch->getLaunchData()['sub'] ?? 'unknown',
            'name'       => $launch->getLaunchData()['name'] ?? '',
            'email'      => $launch->getLaunchData()['email'] ?? '',
            'roles'      => $launch->getLaunchData()['https://purl.imsglobal.org/spec/lti/claim/roles'] ?? [],
            'context'    => $launch->getLaunchData()['https://purl.imsglobal.org/spec/lti/claim/context'] ?? [],
            'resource'   => $launch->getLaunchData()['https://purl.imsglobal.org/spec/lti/claim/resource_link'] ?? [],
            'launch_id'  => $launch->getLaunchId(),
            'is_deep_link' => $launch->isDeepLinkLaunch(),
            'is_submission_review' => $launch->isSubmissionReviewLaunch(),
        ];

        return view('lti.tool', compact('launchData'));
    }

    /**
     * JWKS endpoint - exposes the tool's public key so platforms can verify our JWTs.
     */
    public function jwks()
    {
        $registrations = \App\Models\LtiRegistration::all();

        $keys = [];
        foreach ($registrations as $reg) {
            $jwks = \Packback\Lti1p3\JwksEndpoint::new([$reg->issuer => $reg->tool_private_key]);
            $keys = array_merge($keys, $jwks->getPublicJwks()['keys'] ?? []);
        }

        return response()->json(['keys' => $keys]);
    }
}
