<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in | TradingPlatform</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #0b1120; color: #e2e8f0; font-family: Arial, sans-serif; }
        main { width: min(380px, calc(100% - 40px)); padding: 28px; background: #172235; border: 1px solid #263247; border-radius: 10px; }
        h1 { margin-top: 0; color: #38bdf8; }
        label { display: block; margin: 16px 0 6px; }
        input { box-sizing: border-box; width: 100%; padding: 11px; border: 1px solid #475569; border-radius: 5px; background: #0b1120; color: #e2e8f0; }
        button { width: 100%; margin-top: 20px; padding: 11px; border: 0; border-radius: 5px; background: #0284c7; color: white; font-weight: bold; cursor: pointer; }
        a { color: #38bdf8; }
        .error { color: #fca5a5; }
    </style>
</head>
<body>
<main>
    <h1>Sign in</h1>
    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
        <label><input name="remember" type="checkbox" value="1" style="width:auto"> Remember me</label>
        <button type="submit">Sign in</button>
    </form>
    <p>New client? <a href="{{ route('register') }}">Create an account</a></p>
</main>
</body>
</html>
