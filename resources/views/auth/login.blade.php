<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · LBSNAA OMR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/omr.css') }}?v=1">
</head>
<body>
<div class="login">
    <section class="login-art">
        <div class="brand"><span class="brand-mark"><i class="f"></i><i></i><i></i><i class="f"></i></span>
            <span><b>LBSNAA</b><small>Lal Bahadur Shastri National Academy of Administration</small></span></div>
        <div>
            <div class="bubbles" aria-hidden="true">
                @foreach ([0, 2, 1] as $row => $filled)
                    @for ($o = 0; $o < 4; $o++)
                        <i @if ($o === $filled) class="f" style="animation-delay: {{ 150 + $row * 180 }}ms" @endif></i>
                    @endfor
                @endforeach
            </div>
            <h1>OMR answer sheet evaluation</h1>
            <p>Upload scanned sheets, review doubtful marks, and export results for every mock test and internal assessment.</p>
        </div>
        <p class="small">For authorised staff only.</p>
    </section>
    <section class="login-form">
        <form method="post" action="{{ url('/login') }}">
            @csrf
            <h2>Sign in</h2>
            <p class="muted" style="margin:0 0 22px">Use your admin account.</p>
            @if ($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
            </div>
            <div class="field"><label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label></div>
            <button class="btn" type="submit" style="width:100%;justify-content:center;padding:12px">Sign in</button>
        </form>
    </section>
</div>
</body>
</html>
