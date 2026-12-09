<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LTI Tool</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; background: #f0f4ff; color: #1a1a1a; padding: 2rem; }
        .header { background: #1e3a5f; color: #fff; border-radius: 8px; padding: 1.5rem 2rem; margin-bottom: 1.5rem; }
        .header h1 { font-size: 1.3rem; margin-bottom: .3rem; }
        .header p { font-size: .9rem; color: #93c5fd; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.1); padding: 1.5rem; margin-bottom: 1.25rem; }
        h2 { font-size: 1rem; font-weight: 700; margin-bottom: .75rem; color: #1e3a5f; }
        .row { display: flex; gap: 1rem; flex-wrap: wrap; }
        .row .card { flex: 1; min-width: 200px; }
        .label { font-size: .75rem; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: .05em; margin-bottom: .2rem; }
        .value { font-size: .95rem; color: #111827; }
        .badge { display: inline-block; padding: .2rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 600; margin: .2rem .2rem 0 0; }
        .badge-instructor { background: #fef3c7; color: #92400e; }
        .badge-learner { background: #d1fae5; color: #065f46; }
        .badge-other { background: #e5e7eb; color: #374151; }
        .success-banner { background: #d1fae5; border: 1px solid #6ee7b7; border-radius: 8px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: .75rem; }
        .success-banner .icon { font-size: 1.5rem; }
        code { background: #f3f4f6; padding: .15rem .4rem; border-radius: 4px; font-size: .82rem; }
    </style>
</head>
<body>

<div class="header">
    <h1>LTI 1.3 Tool Provider</h1>
    <p>Launch validated successfully via LTI 1.3 / OIDC</p>
</div>

<div class="success-banner">
    <span class="icon">&#10003;</span>
    <div>
        <strong>JWT signature verified.</strong>
        The platform's identity token was validated against its published JWKS keys.
        Launch ID: <code>{{ $launchData['launch_id'] }}</code>
    </div>
</div>

<div class="row">
    <div class="card">
        <div class="label">User Subject</div>
        <div class="value"><code>{{ $launchData['user'] }}</code></div>
    </div>
    @if($launchData['name'])
    <div class="card">
        <div class="label">Name</div>
        <div class="value">{{ $launchData['name'] }}</div>
    </div>
    @endif
    @if($launchData['email'])
    <div class="card">
        <div class="label">Email</div>
        <div class="value">{{ $launchData['email'] }}</div>
    </div>
    @endif
</div>

@if(!empty($launchData['roles']))
<div class="card">
    <h2>Roles</h2>
    @foreach($launchData['roles'] as $role)
        @php
            $short = last(explode('#', $role));
            $class = str_contains($role, 'Instructor') ? 'badge-instructor' :
                     (str_contains($role, 'Learner') ? 'badge-learner' : 'badge-other');
        @endphp
        <span class="badge {{ $class }}">{{ $short }}</span>
    @endforeach
</div>
@endif

@if(!empty($launchData['context']))
<div class="card">
    <h2>Course Context</h2>
    @if(!empty($launchData['context']['title']))
        <div class="label">Course</div>
        <div class="value" style="margin-bottom:.5rem">{{ $launchData['context']['title'] }}</div>
    @endif
    @if(!empty($launchData['context']['id']))
        <div class="label">Context ID</div>
        <div class="value"><code>{{ $launchData['context']['id'] }}</code></div>
    @endif
</div>
@endif

@if(!empty($launchData['resource']))
<div class="card">
    <h2>Resource Link</h2>
    @if(!empty($launchData['resource']['title']))
        <div class="label">Title</div>
        <div class="value" style="margin-bottom:.5rem">{{ $launchData['resource']['title'] }}</div>
    @endif
    <div class="label">Resource Link ID</div>
    <div class="value"><code>{{ $launchData['resource']['id'] ?? 'n/a' }}</code></div>
</div>
@endif

@if($launchData['is_deep_link'])
<div class="card" style="border:2px solid #6366f1">
    <h2 style="color:#6366f1">Deep Link Launch Detected</h2>
    <p style="font-size:.9rem;color:#374151">This is a Deep Linking request. The tool can return content items to the platform.</p>
</div>
@endif

</body>
</html>
