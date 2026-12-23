
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TradingPlatform | Market Terminal</title>

    <script src="https://unpkg.com/lightweight-charts@4.2.2/dist/lightweight-charts.standalone.production.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #0b1120;
            color: #e2e8f0;
            font-family: Arial, sans-serif;
        }

        header {
            height: 65px;
            background: #111827;
            border-bottom: 1px solid #263247;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
        }

        header h2 {
            color: #38bdf8;
            margin: 0;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-actions a {
            color: #38bdf8;
        }

        .header-actions button {
            padding: 8px 12px;
            border: 1px solid #475569;
            border-radius: 5px;
            background: #172235;
            color: #e2e8f0;
            cursor: pointer;
        }

        .status {
            color: #22c55e;
            font-size: 13px;
        }

        .container {
            padding: 25px;
        }

        .market-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .card {
            background: #172235;
            border: 1px solid #263247;
            border-radius: 10px;
            padding: 18px;
        }

        .coin-name {
            color: #94a3b8;
            font-size: 14px;
        }

        .coin-price {
            font-size: 23px;
            font-weight: bold;
            margin-top: 12px;
        }

        .positive {
            color: #22c55e;
        }

        .negative {
            color: #ef4444;
        }

        .main-layout {
            display: grid;
            grid-template-columns: minmax(0, 3fr) minmax(220px, 1fr);
            gap: 20px;
            margin-top: 25px;
        }

        .trade-layout {
            display: grid;
            grid-template-columns: minmax(260px, 1fr) minmax(0, 1.5fr);
            gap: 20px;
            margin-top: 25px;
        }

        .trade-form label {
            display: block;
            margin: 16px 0 6px;
        }

        .trade-form input,
        .trade-form select {
            width: 100%;
            padding: 10px;
            border: 1px solid #475569;
            border-radius: 5px;
            background: #0b1120;
            color: #e2e8f0;
        }

        .order-actions {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }

        .order-actions button {
            flex: 1;
            padding: 11px;
            border: 0;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .buy-button {
            background: #15803d;
        }

        .sell-button {
            background: #b91c1c;
        }

        .notice {
            margin-top: 16px;
            color: #fbbf24;
            font-size: 13px;
        }

        .feedback {
            margin: 12px 0;
            padding: 10px;
            border-radius: 5px;
        }

        .feedback-success {
            background: #14532d;
            color: #bbf7d0;
        }

        .feedback-error {
            background: #7f1d1d;
            color: #fecaca;
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .orders-table th,
        .orders-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #263247;
        }

        .buy-text {
            color: #4ade80;
        }

        .sell-text {
            color: #f87171;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .intervals button {
            background: #263247;
            color: white;
            border: none;
            padding: 8px 12px;
            margin: 3px;
            cursor: pointer;
            border-radius: 5px;
        }

        .intervals button.active {
            background: #0284c7;
        }

        #chart {
            width: 100%;
            height: 450px;
            margin-top: 20px;
        }

        .coin-row {
            padding: 15px 8px;
            border-bottom: 1px solid #263247;
            cursor: pointer;
        }

        .coin-row:hover {
            background: #263247;
        }

        .coin-row strong {
            color: #38bdf8;
        }

        .muted {
            color: #94a3b8;
        }

        #message {
            margin-top: 12px;
            color: #94a3b8;
            font-size: 13px;
        }

        @media(max-width: 850px) {
            .market-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .main-layout {
                grid-template-columns: 1fr;
            }

            .trade-layout {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 500px) {
            .container {
                padding: 12px;
            }

            .market-grid {
                grid-template-columns: 1fr;
            }

            #chart {
                height: 350px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>TradingPlatform</h2>
    <div class="header-actions">
        @auth
            <a href="{{ route('wallet.show') }}">My wallet</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Sign out</button>
            </form>
        @else
            <a href="{{ route('login') }}">Sign in</a>
            <a href="{{ route('register') }}">Create account</a>
        @endauth
        <span class="status">● Binance Market Connected</span>
    </div>
</header>

<div class="container">

    <h2>Market Overview</h2>

    <div class="market-grid">

        <div class="card">
            <div class="coin-name">Bitcoin / USDT</div>
            <div class="coin-price" id="BTCUSDT-price">Loading...</div>
            <div id="BTCUSDT-change" class="muted">Binance</div>
        </div>

        <div class="card">
            <div class="coin-name">Ethereum / USDT</div>
            <div class="coin-price" id="ETHUSDT-price">Loading...</div>
            <div id="ETHUSDT-change" class="muted">Binance</div>
        </div>

        <div class="card">
            <div class="coin-name">BNB / USDT</div>
            <div class="coin-price" id="BNBUSDT-price">Loading...</div>
            <div id="BNBUSDT-change" class="muted">Binance</div>
        </div>

        <div class="card">
            <div class="coin-name">Solana / USDT</div>
            <div class="coin-price" id="SOLUSDT-price">Loading...</div>
            <div id="SOLUSDT-change" class="muted">Binance</div>
        </div>

    </div>

    <div class="main-layout">

        <div class="card">

            <div class="chart-header">

                <div>
                    <h2 id="chart-title">BTC / USDT</h2>
                    <span class="muted">Japanese Candlestick Chart</span>
                </div>

                <div class="intervals">
                    <button data-interval="1m">1m</button>
                    <button data-interval="5m">5m</button>
                    <button data-interval="15m">15m</button>
                    <button data-interval="1h" class="active">1h</button>
                    <button data-interval="4h">4h</button>
                    <button data-interval="1d">1d</button>
                </div>

            </div>

            <div id="chart"></div>

            <div id="message">Connecting to Binance...</div>

        </div>

        <div class="card">

            <h3>Market Watchlist</h3>

            <div class="coin-row" data-symbol="BTCUSDT">
                <strong>BTC / USDT</strong>
                <div class="muted">Bitcoin</div>
            </div>

            <div class="coin-row" data-symbol="ETHUSDT">
                <strong>ETH / USDT</strong>
                <div class="muted">Ethereum</div>
            </div>

            <div class="coin-row" data-symbol="BNBUSDT">
                <strong>BNB / USDT</strong>
                <div class="muted">BNB</div>
            </div>

            <div class="coin-row" data-symbol="SOLUSDT">
                <strong>SOL / USDT</strong>
                <div class="muted">Solana</div>
            </div>

        </div>

    </div>

    <div class="trade-layout">
        <section class="card" aria-labelledby="order-form-title">
            <h2 id="order-form-title">Place an order</h2>

            @if (session('success'))
                <p class="feedback feedback-success" role="status">{{ session('success') }}</p>
            @endif

            @if ($errors->any())
                <div class="feedback feedback-error" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @auth
                @if ($assets->isEmpty())
                    <p class="muted">No active assets are available for trading yet.</p>
                @else
                    <form class="trade-form" method="POST" action="{{ route('trading.orders.store') }}">
                        @csrf
                        <label for="trade-asset">Asset</label>
                        <select id="trade-asset" name="asset_id" required>
                            @foreach ($assets as $asset)
                                <option
                                    value="{{ $asset->id }}"
                                    data-price="{{ $asset->prices->first()?->price }}"
                                    @selected(old('asset_id', $assets->first()->id) == $asset->id)
                                >
                                    {{ $asset->symbol }} — {{ $asset->name }}
                                </option>
                            @endforeach
                        </select>

                        <label for="order-quantity">Quantity</label>
                        <input
                            id="order-quantity"
                            name="quantity"
                            type="number"
                            min="0.0001"
                            max="99999999999.9999"
                            step="0.0001"
                            value="{{ old('quantity') }}"
                            required
                        >

                        <label for="order-price">Limit price per asset</label>
                        <input
                            id="order-price"
                            name="price"
                            type="number"
                            min="0.0001"
                            max="99999999999.9999"
                            step="0.0001"
                            value="{{ old('price') }}"
                            required
                        >
                        <p class="muted">The latest stored asset price is filled in when available. You can change it before submitting.</p>

                        <div class="order-actions">
                            <button class="buy-button" type="submit" name="type" value="buy">Buy</button>
                            <button class="sell-button" type="submit" name="type" value="sell">Sell</button>
                        </div>
                    </form>
                @endif
            @else
                <p class="muted">Sign in to place a buy or sell order.</p>
                <p><a href="{{ route('login') }}">Sign in</a> or <a href="{{ route('register') }}">create an account</a>.</p>
            @endauth

            <p class="notice">Orders are saved as pending requests. They do not execute trades or move wallet funds.</p>
        </section>

        @auth
            <section class="card" aria-labelledby="recent-orders-title">
                <h2 id="recent-orders-title">Your recent orders</h2>
                @if ($orders->isEmpty())
                    <p class="muted">You have not placed any orders yet.</p>
                @else
                    <div style="overflow-x: auto">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Asset</th>
                                    <th>Side</th>
                                    <th>Quantity</th>
                                    <th>Limit price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{ $order->asset->symbol }}</td>
                                        <td class="{{ $order->type }}-text">{{ strtoupper($order->type) }}</td>
                                        <td>{{ $order->quantity }}</td>
                                        <td>{{ $order->price }}</td>
                                        <td>{{ ucfirst($order->status) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endauth
    </div>

</div>

<script>
    const symbols = [
        'BTCUSDT',
        'ETHUSDT',
        'BNBUSDT',
        'SOLUSDT'
    ];

    let currentSymbol = 'BTCUSDT';
    let currentInterval = '1h';

    const chartElement = document.getElementById('chart');
    const tradeAssetSelect = document.getElementById('trade-asset');
    const orderPriceInput = document.getElementById('order-price');

    function fillLatestOrderPrice() {
        const latestPrice = tradeAssetSelect?.selectedOptions[0]?.dataset.price;

        if (latestPrice && orderPriceInput && !orderPriceInput.value) {
            orderPriceInput.value = Number(latestPrice).toFixed(4);
        }
    }

    tradeAssetSelect?.addEventListener('change', () => {
        const latestPrice = tradeAssetSelect.selectedOptions[0]?.dataset.price;

        if (latestPrice && orderPriceInput) {
            orderPriceInput.value = Number(latestPrice).toFixed(4);
        }
    });

    fillLatestOrderPrice();

    const chart = LightweightCharts.createChart(chartElement, {
        width: chartElement.clientWidth,
        height: 450,

        layout: {
            background: { color: '#172235' },
            textColor: '#cbd5e1'
        },

        grid: {
            vertLines: { color: '#263247' },
            horzLines: { color: '#263247' }
        },

        rightPriceScale: {
            borderColor: '#334155'
        },

        timeScale: {
            borderColor: '#334155',
            timeVisible: true,
            secondsVisible: false
        }
    });

    const candleSeries = chart.addCandlestickSeries({
        upColor: '#22c55e',
        downColor: '#ef4444',
        borderUpColor: '#22c55e',
        borderDownColor: '#ef4444',
        wickUpColor: '#22c55e',
        wickDownColor: '#ef4444'
    });

    const volumeSeries = chart.addHistogramSeries({
        priceFormat: {
            type: 'volume'
        },
        priceScaleId: '',
        scaleMargins: {
            top: 0.82,
            bottom: 0
        }
    });

    async function loadCandles() {

        const message = document.getElementById('message');

        message.textContent = 'Loading candlestick data...';

        try {

            const url =
                `/market/klines?symbol=${currentSymbol}` +
                `&interval=${currentInterval}&limit=200`;

            const response = await fetch(url);

            if (!response.ok) {
                throw new Error('Binance API request failed');
            }

            const result = await response.json();

            if (!result.success || !result.candles.length) {
                throw new Error('No candlestick data available');
            }

            const candles = result.candles.map(candle => ({
                time: candle.time,
                open: candle.open,
                high: candle.high,
                low: candle.low,
                close: candle.close
            }));

            const volumes = result.candles.map(candle => ({
                time: candle.time,
                value: candle.volume,
                color: candle.close >= candle.open
                    ? 'rgba(34,197,94,0.45)'
                    : 'rgba(239,68,68,0.45)'
            }));

            candleSeries.setData(candles);
            volumeSeries.setData(volumes);

            chart.timeScale().fitContent();

            message.textContent =
                `${result.count} candles loaded from ${result.source}`;

        } catch (error) {

            console.error(error);

            message.textContent =
                'Unable to load candles: ' + error.message;
        }
    }

    async function loadPrices() {

        for (const symbol of symbols) {

            try {

                const response = await fetch(
                    `/market/price?symbol=${symbol}`
                );

                if (!response.ok) {
                    throw new Error('Price request failed');
                }

                const result = await response.json();

                if (!result.success) continue;

                document.getElementById(
                    symbol + '-price'
                ).textContent =
                    Number(result.price).toLocaleString(
                        'en-US',
                        {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 8
                        }
                    ) + ' USDT';

            } catch (error) {

                console.error(symbol, error);

                document.getElementById(
                    symbol + '-price'
                ).textContent = 'Unavailable';
            }
        }
    }

    document.querySelectorAll('[data-symbol]').forEach(element => {

        element.addEventListener('click', () => {

            currentSymbol = element.dataset.symbol;

            document.getElementById('chart-title').textContent =
                currentSymbol.replace('USDT', ' / USDT');

            loadCandles();
        });
    });

    document.querySelectorAll('[data-interval]').forEach(button => {

        button.addEventListener('click', () => {

            document.querySelectorAll('[data-interval]')
                .forEach(item => item.classList.remove('active'));

            button.classList.add('active');

            currentInterval = button.dataset.interval;

            loadCandles();
        });
    });

    window.addEventListener('resize', () => {

        chart.applyOptions({
            width: chartElement.clientWidth
        });

    });

    loadCandles();
    loadPrices();

    setInterval(loadPrices, 10000);
</script>

</body>
</html>
