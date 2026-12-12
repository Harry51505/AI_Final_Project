<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CareerMatch') · CareerMatch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <style>
        :root { --ink: #17243a; --muted: #66748a; --line: #e5eaf1; --brand: #4e62eb; --mint: #d9f7ec; }
        body { background: #f6f8fc; color: var(--ink); min-height: 100vh; }
        .site-nav { background: rgba(255,255,255,.92); border-bottom: 1px solid var(--line); }
        .brand-mark { color: var(--brand); font-weight: 800; letter-spacing: -.04em; }
        .hero-panel { background: radial-gradient(circle at 80% 10%, #d9f7ec 0, transparent 34%), linear-gradient(135deg, #f0f3ff, #fff 64%); border: 1px solid var(--line); border-radius: 1.5rem; }
        .eyebrow { color: var(--brand); font-size: .78rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .card { border: 1px solid var(--line); border-radius: 1rem; box-shadow: 0 12px 35px rgba(30, 48, 80, .045); }
        .text-muted { color: var(--muted) !important; }
        .btn-primary { background: var(--brand); border-color: var(--brand); }
        .btn-primary:hover { background: #394bd1; border-color: #394bd1; }
        .skill-chip { background: #eef1ff; color: #3848be; }
        .skill-missing { background: #fff4df; color: #895d0c; }
        .score { color: var(--brand); font-size: 1.7rem; font-weight: 800; }
        .progress { height: .55rem; background: #edf0f6; }
        .progress-bar { background: linear-gradient(90deg, #5368ef, #62cfa7); }
        .upload-box { border: 1px dashed #b9c3d5; border-radius: .85rem; background: #fbfcff; }
        .auth-wrap { max-width: 480px; }
        footer { color: var(--muted); }
    </style>
</head>
<body>
    <nav class="site-nav navbar navbar-expand-lg">
        <div class="container py-2">
            <a class="navbar-brand brand-mark" href="{{ route('home') }}">CareerMatch<span class="text-dark">.</span></a>
            <div class="ms-auto d-flex align-items-center gap-2">
                @auth
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('dashboard') }}">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-dark" type="submit">Sign out</button>
                    </form>
                @else
                    <a class="btn btn-sm btn-link text-decoration-none" href="{{ route('login') }}">Sign in</a>
                    <a class="btn btn-sm btn-primary px-3" href="{{ route('register') }}">Create account</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4 py-lg-5">
        @yield('content')
    </main>

    <footer class="container pb-4 small">CareerMatch · Resume files are kept private to your account.</footer>
</body>
</html>
