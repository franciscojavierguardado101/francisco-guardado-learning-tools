@extends('layouts.app')
@section('title', 'Register Platform')

@section('content')
<div class="card">
    <h1>Register a Platform</h1>
    <p style="color:#6b7280;font-size:.9rem;margin-bottom:1.5rem">
        Enter the details from your LMS (Canvas, Moodle, Blackboard, etc.). These values are found in the LMS's LTI 1.3 developer keys or external tools settings.
    </p>

    <form method="POST" action="{{ route('lti.registrations.store') }}">
        @csrf

        <div class="form-group">
            <label>Issuer URL</label>
            <input type="url" name="issuer" value="{{ old('issuer') }}" placeholder="https://canvas.instructure.com" required>
            <p class="hint">The platform's issuer identifier (found in LMS LTI settings).</p>
        </div>

        <div class="form-group">
            <label>Client ID</label>
            <input type="text" name="client_id" value="{{ old('client_id') }}" placeholder="12345" required>
            <p class="hint">Assigned by the LMS when you register this tool.</p>
        </div>

        <div class="form-group">
            <label>JWKS / Key Set URL</label>
            <input type="url" name="key_set_url" value="{{ old('key_set_url') }}" placeholder="https://canvas.instructure.com/api/lti/security/jwks" required>
            <p class="hint">The LMS endpoint where the platform's public keys are published.</p>
        </div>

        <div class="form-group">
            <label>Auth Login URL (OIDC)</label>
            <input type="url" name="auth_login_url" value="{{ old('auth_login_url') }}" placeholder="https://canvas.instructure.com/api/lti/authorize_redirect" required>
            <p class="hint">The LMS OIDC authorization endpoint.</p>
        </div>

        <div class="form-group">
            <label>Auth Token URL</label>
            <input type="url" name="auth_token_url" value="{{ old('auth_token_url') }}" placeholder="https://canvas.instructure.com/login/oauth2/token" required>
            <p class="hint">The LMS OAuth 2.0 token endpoint (for AGS grade passback).</p>
        </div>

        <div class="form-group">
            <label>Auth Server <span style="font-weight:400;color:#9ca3af">(optional)</span></label>
            <input type="url" name="auth_server" value="{{ old('auth_server') }}" placeholder="https://canvas.instructure.com">
            <p class="hint">Leave blank unless the LMS uses a separate auth server.</p>
        </div>

        <div class="form-group">
            <label>Deployment IDs</label>
            <textarea name="deployment_ids" rows="3" placeholder="One deployment ID per line&#10;e.g.&#10;deployment_1&#10;deployment_2">{{ old('deployment_ids') }}</textarea>
            <p class="hint">Provided by the LMS after adding the tool. One per line.</p>
        </div>

        <button type="submit" class="btn btn-primary">Register Platform &amp; Generate Keys</button>
    </form>
</div>
@endsection
