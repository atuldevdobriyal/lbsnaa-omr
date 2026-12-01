<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · LBSNAA OMR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/omr.css') }}?v=1">
</head>
<body>
<div class="shell">
    <aside class="side">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark"><i class="f"></i><i></i><i></i><i class="f"></i></span>
            <span><b>LBSNAA</b><small>OMR evaluation</small></span>
        </a>
        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Dashboard</a>
            <a href="{{ route('exams.index') }}" class="{{ request()->routeIs('exams.*', 'sheets.*') && ! request()->routeIs('exams.create') ? 'on' : '' }}">Exams &amp; results</a>
            <a href="{{ route('exams.create') }}" class="{{ request()->routeIs('exams.create') ? 'on' : '' }}">New exam</a>
        </nav>
        <div class="side-foot">
            Signed in as<br><strong>{{ auth()->user()->name }}</strong>
            <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
        </div>
    </aside>
    <main class="main">
        @if (session('ok'))<div class="flash ok">{{ session('ok') }}</div>@endif
        @if (session('err'))<div class="flash err">{{ session('err') }}</div>@endif
        @if ($errors->any())
            <div class="errors"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
