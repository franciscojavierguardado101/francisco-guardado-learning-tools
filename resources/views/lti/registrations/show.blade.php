@extends('layouts.app')
@section('title', 'Platform: ' . $registration->issuer)

@section('content')
<div class="card">
    <h1>{{ $registration->issuer }}</h1>
    <p style="color:#6b7280;font-size:.85rem">Client ID: <code>{{ $registration->client_id }}</code></p>

    <table style="margin-top:1rem">
        <tr><th style="width:180px">JWKS URL</th><td><code>{{ $registration->key_set_url }}</code></td></tr>
        <tr><th>Auth Login URL</th><td><code>{{ $registration->auth_login_url }}</code></td></tr>
        <tr><th>Auth Token URL</th><td><code>{{ $registration->auth_token_url }}</code></td></tr>
        @if($registration->auth_server)
        <tr><th>Auth Server</th><td><code>{{ $registration->auth_server }}</code></td></tr>
        @endif
        <tr><th>Registered</th><td>{{ $registration->created_at->format('M j, Y g:i A') }}</td></tr>
    </table>
</div>

<div class="card">
    <h2>Deployments</h2>
    @forelse($registration->deployments as $dep)
        <code style="display:block;margin-bottom:.4rem">{{ $dep->deployment_id }}</code>
    @empty
        <p style="color:#6b7280;font-size:.9rem">No deployments configured.</p>
    @endforelse
</div>

<div class="card">
    <h2>Tool URLs for LMS Configuration</h2>
    <p style="font-size:.85rem;color:#6b7280;margin-bottom:.75rem">Copy these into your LMS external tool settings.</p>
    <table>
        <tr><th style="width:200px">OIDC Login URL</th><td><code>{{ route('lti.login') }}</code></td></tr>
        <tr><th>Launch / Redirect URL</th><td><code>{{ route('lti.launch') }}</code></td></tr>
        <tr><th>JWKS URL</th><td><code>{{ route('lti.jwks') }}</code></td></tr>
    </table>
</div>

<div class="card">
    <h2>Tool Public Key</h2>
    <p style="font-size:.85rem;color:#6b7280;margin-bottom:.75rem">
        Some LMS platforms require you to paste the tool's public key directly instead of using the JWKS URL.
    </p>
    <pre>{{ $publicKey }}</pre>
</div>

<div class="card" style="border:1px solid #fca5a5">
    <h2 style="color:#dc2626">Danger Zone</h2>
    <p style="font-size:.85rem;color:#6b7280;margin-bottom:.75rem">
        Deleting this registration will break any active LTI launches from this platform.
    </p>
    <form method="POST" action="{{ route('lti.registrations.destroy', $registration) }}"
          onsubmit="return confirm('Delete this registration? This cannot be undone.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">Delete Registration</button>
    </form>
</div>
@endsection
