<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Services\MarketDataService;
use App\Services\BinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;

class MarketController extends Controller
{
    /**
     * Display active market assets.
     */
    public function index()
    {
        $assets = Asset::with([
            'prices' => fn ($query) => $query
                ->latest('captured_at')
                ->limit(1)
        ])
        ->where('is_active', true)
        ->get();

        return response()->json($assets);
    }

    /**
     * Import market data.
     */
    public function scrape(
        Request $request,
        MarketDataService $marketData
    ) {
        $request->validate([
            'url' => ['required', 'url'],
        ]);

        try {
            return response()->json(
                $marketData->importMarketData($request->url)
            );

        } catch (\Throwable $e) {

            Log::error('Market scraping failed', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to import market data.'
            ], 500);
        }
    }

    /**
     * Retrieve historical Binance candlesticks.
     */
    public function klines(
        Request $request,
        BinanceService $binance
    ) {
        $validated = $request->validate([
            'symbol' => [
                'required',
                'string',
                'in:BTCUSDT,ETHUSDT,BNBUSDT,SOLUSDT'
            ],

            'interval' => [
                'required',
                'string',
                'in:1m,5m,15m,1h,4h,1d'
            ],

            'limit' => [
                'nullable',
                'integer',
                'min:1',
                'max:1000'
            ],
        ]);

        try {

            $result = $binance->getKlines(
                $validated['symbol'],
                $validated['interval'],
                $validated['limit'] ?? 200
            );

            return response()->json($result);

        } catch (ConnectionException $e) {

            Log::error('Binance connection failed', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Unable to connect to Binance.'
            ], 503);

        } catch (\Throwable $e) {

            Log::error('Binance klines error', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Unable to retrieve candlestick data.'
            ], 502);
        }
    }

    /**
     * Retrieve the latest Binance cryptocurrency price.
     */
    public function price(
        Request $request,
        BinanceService $binance
    ) {
        $validated = $request->validate([
            'symbol' => [
                'required',
                'string',
                'in:BTCUSDT,ETHUSDT,BNBUSDT,SOLUSDT'
            ],
        ]);

        try {

            $result = $binance->getPrice(
                $validated['symbol']
            );

            return response()->json([
                'success' => true,
                'symbol' => $result['symbol'],
                'price' => $result['price'],
                'source' => $result['source'],
            ]);

        } catch (ConnectionException $e) {

            Log::error('Binance price connection failed', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Unable to connect to Binance.'
            ], 503);

        } catch (\Throwable $e) {

            Log::error('Binance price retrieval failed', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Unable to retrieve cryptocurrency price.'
            ], 502);
        }
    }
}
