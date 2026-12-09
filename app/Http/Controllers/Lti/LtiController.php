<?php

namespace App\Http\Controllers\Lti;

use App\Http\Controllers\Controller;
use App\Services\LtiCache;
use App\Services\LtiCookie;
use App\Services\LtiDatabase;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use App\Services\LtiMessageFactory;
use Packback\Lti1p3\LtiOidcLogin;
use Packback\Lti1p3\LtiServiceConnector;

class LtiController extends Controller
{
    private LtiServiceConnector $serviceConnector;

    public function __construct(
        private readonly LtiDatabase $db,
        private readonly LtiCache $cache,
        private readonly LtiCookie $cookie,
    ) {
        $this->serviceConnector = new LtiServiceConnector($cache, new Client());
    }

    public function login(Request $request)
    {
        $launch = LtiOidcLogin::new($this->db, $this->cache, $this->cookie);

        return $launch->doOidcLoginRedirect(route('lti.launch'), $request->all())
            ->doRedirect();
    }

    public function launch(Request $request)
    {
        $factory = new LtiMessageFactory($this->db, $this->serviceConnector, $this->cache, $this->cookie);
        $launch = $factory->create($request->all());

        $body = $launch->getBody();

        $launchData = [
            'user'       => $body['sub'] ?? 'unknown',
            'name'       => $body['name'] ?? '',
            'email'      => $body['email'] ?? '',
            'roles'      => $body['https://purl.imsglobal.org/spec/lti/claim/roles'] ?? [],
            'context'    => $body['https://purl.imsglobal.org/spec/lti/claim/context'] ?? [],
            'resource'   => $body['https://purl.imsglobal.org/spec/lti/claim/resource_link'] ?? [],
            'launch_id'  => $launch->getLaunchId(),
            'is_deep_link' => false,
            'is_submission_review' => false,
        ];

        return view('lti.tool', compact('launchData'));
    }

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
