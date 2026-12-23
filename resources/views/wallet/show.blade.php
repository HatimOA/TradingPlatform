<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wallet | TradingPlatform</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: #0b1120; color: #e2e8f0; font-family: Arial, sans-serif; }
        header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 18px 25px; background: #111827; border-bottom: 1px solid #263247; }
        header h1 { margin: 0; color: #38bdf8; font-size: 22px; }
        nav { display: flex; align-items: center; gap: 16px; }
        a { color: #38bdf8; }
        button { padding: 8px 12px; border: 1px solid #475569; border-radius: 5px; background: #172235; color: #e2e8f0; cursor: pointer; }
        main { width: min(760px, calc(100% - 32px)); margin: 36px auto; }
        .card { padding: 24px; background: #172235; border: 1px solid #263247; border-radius: 10px; }
        .balance { margin: 12px 0; font-size: clamp(32px, 8vw, 48px); font-weight: bold; }
        .muted { color: #94a3b8; }
    </style>
</head>
<body>
<header>
    <h1>TradingPlatform</h1>
    <nav>
        <a href="{{ route('trading.dashboard') }}">Market</a>
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Sign out</button>
        </form>
    </nav>
</header>
<main>
    <h2>My wallet</h2>
    <section class="card" aria-label="Your private wallet balance">
        <p class="muted">Available balance</p>
        <p class="balance">{{ number_format((float) $wallet->balance, 2) }} {{ $wallet->currency }}</p>
        <p class="muted">This wallet is visible only to your signed-in account. Deposits and withdrawals are not enabled.</p>
    </section>
</main>
</body>
</html>
