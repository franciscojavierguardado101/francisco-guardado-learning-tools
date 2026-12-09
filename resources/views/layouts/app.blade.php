<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LTI Tool Provider')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; background: #f5f5f5; color: #1a1a1a; }
        .navbar { background: #1e3a5f; color: #fff; padding: 1rem 2rem; display: flex; align-items: center; gap: 2rem; }
        .navbar a { color: #93c5fd; text-decoration: none; font-size: .9rem; }
        .navbar a:hover { color: #fff; }
        .navbar .brand { font-weight: 700; font-size: 1.1rem; color: #fff; }
        .container { max-width: 960px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.1); padding: 1.5rem; margin-bottom: 1.5rem; }
        h1 { font-size: 1.5rem; margin-bottom: 1rem; }
        h2 { font-size: 1.1rem; margin-bottom: .75rem; color: #374151; }
        .btn { display: inline-block; padding: .5rem 1rem; border-radius: 6px; font-size: .9rem; cursor: pointer; text-decoration: none; border: none; }
        .btn-primary { background: #1e3a5f; color: #fff; }
        .btn-primary:hover { background: #163055; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm { padding: .3rem .7rem; font-size: .8rem; }
        .alert { padding: .75rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .6rem .75rem; border-bottom: 1px solid #e5e7eb; font-size: .9rem; }
        th { background: #f9fafb; font-weight: 600; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: .3rem; color: #374151; }
        input, textarea { width: 100%; padding: .5rem .75rem; border: 1px solid #d1d5db; border-radius: 6px; font-size: .9rem; }
        input:focus, textarea:focus { outline: 2px solid #1e3a5f; border-color: transparent; }
        .hint { font-size: .8rem; color: #6b7280; margin-top: .25rem; }
        .badge { display: inline-block; padding: .2rem .5rem; border-radius: 999px; font-size: .75rem; font-weight: 600; }
        .badge-blue { background: #dbeafe; color: #1d4ed8; }
        code { background: #f3f4f6; padding: .15rem .4rem; border-radius: 4px; font-size: .85rem; word-break: break-all; }
        pre { background: #1e293b; color: #e2e8f0; padding: 1rem; border-radius: 6px; font-size: .8rem; overflow-x: auto; white-space: pre-wrap; }
    </style>
</head>
<body>
    <nav class="navbar">
        <span class="brand">LTI 1.3 Tool Provider</span>
        <a href="{{ route('lti.registrations.index') }}">Platforms</a>
        <a href="{{ route('lti.registrations.create') }}">+ Register Platform</a>
        <a href="{{ route('lti.jwks') }}" target="_blank">JWKS</a>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
