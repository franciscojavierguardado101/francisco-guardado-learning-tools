<?php

namespace App\Http\Controllers\Lti;

use App\Http\Controllers\Controller;
use App\Models\LtiDeployment;
use App\Models\LtiRegistration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = LtiRegistration::withCount('deployments')->latest()->get();

        return view('lti.registrations.index', compact('registrations'));
    }

    public function create()
    {
        return view('lti.registrations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'issuer'         => 'required|url',
            'client_id'      => 'required|string',
            'key_set_url'    => 'required|url',
            'auth_token_url' => 'required|url',
            'auth_login_url' => 'required|url',
            'auth_server'    => 'nullable|url',
            'deployment_ids' => 'required|string',
        ]);

        $privateKey = $this->generateRsaKeyPair();

        $registration = LtiRegistration::create([
            'issuer'          => $data['issuer'],
            'client_id'       => $data['client_id'],
            'key_set_url'     => $data['key_set_url'],
            'auth_token_url'  => $data['auth_token_url'],
            'auth_login_url'  => $data['auth_login_url'],
            'auth_server'     => $data['auth_server'] ?? null,
            'tool_private_key' => $privateKey,
        ]);

        foreach (array_filter(array_map('trim', explode("\n", $data['deployment_ids']))) as $deploymentId) {
            LtiDeployment::create([
                'lti_registration_id' => $registration->id,
                'deployment_id'       => $deploymentId,
            ]);
        }

        return redirect()->route('lti.registrations.show', $registration)
            ->with('success', 'Platform registered. Copy the tool URLs below and configure them in your LMS.');
    }

    public function show(LtiRegistration $registration)
    {
        $registration->load('deployments');
        $publicKey = $this->extractPublicKey($registration->getRawOriginal('tool_private_key'));

        return view('lti.registrations.show', compact('registration', 'publicKey'));
    }

    public function destroy(LtiRegistration $registration)
    {
        $registration->delete();

        return redirect()->route('lti.registrations.index')
            ->with('success', 'Registration deleted.');
    }

    private function generateRsaKeyPair(): string
    {
        $config = [
            'digest_alg'       => 'sha256',
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];

        $key = openssl_pkey_new($config);
        openssl_pkey_export($key, $privateKey);

        return $privateKey;
    }

    private function extractPublicKey(string $privateKey): string
    {
        $key = openssl_pkey_get_private($privateKey);
        $details = openssl_pkey_get_details($key);

        return $details['key'];
    }
}
