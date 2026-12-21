<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class BinanceService
{
    private string $baseUrl = 'https://api.binance.com';

    /**
     * Get the latest cryptocurrency price.
     */
    public function getPrice(string $symbol): array
    {
        $response = Http::acceptJson()
            ->timeout(15)
            ->get($this->baseUrl . '/api/v3/ticker/price', [
                'symbol' => strtoupper($symbol),
            ]);

        if (!$response->successful()) {
            throw new RuntimeException(
                'Binance price API returned HTTP ' . $response->status()
            );
        }

        $data = $response->json();

        if (!is_array($data) || !isset($data['symbol'], $data['price'])) {
            throw new RuntimeException('Invalid Binance price response.');
        }

        return [
            'symbol' => $data['symbol'],
            'price' => (float) $data['price'],
            'source' => 'Binance',
        ];
    }

    /**
     * Get 24-hour market statistics.
     */
    public function get24hrTicker(string $symbol): array
    {
        $response = Http::acceptJson()
            ->timeout(15)
            ->get($this->baseUrl . '/api/v3/ticker/24hr', [
                'symbol' => strtoupper($symbol),
            ]);

        if (!$response->successful()) {
            throw new RuntimeException(
                'Binance 24hr API returned HTTP ' . $response->status()
            );
        }

        $data = $response->json();

        $fields = [
            'symbol',
            'lastPrice',
            'priceChange',
            'priceChangePercent',
            'volume',
        ];

        if (!is_array($data)) {
            throw new RuntimeException('Invalid Binance 24hr response.');
        }

        foreach ($fields as $field) {
            if (!isset($data[$field])) {
                throw new RuntimeException(
                    'Missing Binance field: ' . $field
                );
            }
        }

        return [
            'symbol' => $data['symbol'],
            'price' => (float) $data['lastPrice'],
            'variation' => (float) $data['priceChange'],
            'variation_percent' => (float) $data['priceChangePercent'],
            'volume' => (float) $data['volume'],
            'source' => 'Binance',
        ];
    }

    /**
     * Get historical candlestick data.
     */
    public function getKlines(
        string $symbol,
        string $interval,
        int $limit = 200
    ): array {
        $response = Http::acceptJson()
            ->timeout(15)
            ->get($this->baseUrl . '/api/v3/klines', [
                'symbol' => strtoupper($symbol),
                'interval' => $interval,
                'limit' => $limit,
            ]);

        if (!$response->successful()) {
            throw new RuntimeException(
                'Binance candlestick API returned HTTP ' .
                $response->status()
            );
        }

        $data = $response->json();

        if (!is_array($data)) {
            throw new RuntimeException(
                'Invalid Binance candlestick response.'
            );
        }

        $candles = [];

        foreach ($data as $candle) {
            if (!is_array($candle) || count($candle) < 6) {
                continue;
            }

            $candles[] = [
                'time' => (int) ($candle[0] / 1000),
                'open' => (float) $candle[1],
                'high' => (float) $candle[2],
                'low' => (float) $candle[3],
                'close' => (float) $candle[4],
                'volume' => (float) $candle[5],
            ];
        }

        return [
            'success' => true,
            'source' => 'Binance',
            'symbol' => strtoupper($symbol),
            'interval' => $interval,
            'count' => count($candles),
            'candles' => $candles,
        ];
    }
}


