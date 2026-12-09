@extends('layouts.app')
@section('title', 'Registered Platforms')

@section('content')
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
        <h1>Registered Platforms</h1>
        <a href="{{ route('lti.registrations.create') }}" class="btn btn-primary">+ Register Platform</a>
    </div>

    @if($registrations->isEmpty())
        <p style="color:#6b7280">No platforms registered yet. Add an LMS like Canvas or Moodle to get started.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Issuer</th>
                    <th>Client ID</th>
                    <th>Deployments</th>
                    <th>Registered</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($registrations as $reg)
                <tr>
                    <td><code>{{ $reg->issuer }}</code></td>
                    <td><code>{{ $reg->client_id }}</code></td>
                    <td><span class="badge badge-blue">{{ $reg->deployments_count }}</span></td>
                    <td>{{ $reg->created_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('lti.registrations.show', $reg) }}" class="btn btn-primary btn-sm">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="card">
    <h2>Tool Endpoints</h2>
    <p style="font-size:.85rem;color:#6b7280;margin-bottom:.75rem">
        Configure these URLs in your LMS when setting up an external tool.
    </p>
    <table>
        <tr><th style="width:180px">OIDC Login URL</th><td><code>{{ route('lti.login') }}</code></td></tr>
        <tr><th>Launch / Redirect URL</th><td><code>{{ route('lti.launch') }}</code></td></tr>
        <tr><th>JWKS URL</th><td><code>{{ route('lti.jwks') }}</code></td></tr>
    </table>
</div>
@endsection
