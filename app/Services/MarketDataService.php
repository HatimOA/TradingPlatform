<?php

namespace App\Services;

use App\Events\PriceUpdated;
use App\Models\Asset;
use App\Models\MarketPrice;
use Illuminate\Support\Facades\DB;

class MarketDataService
{
    public function __construct(
        private WebScrapingService $scraper
    ) {}

    public function importMarketData(string $url): array
    {
        $result = $this->scraper->scrape($url);

        if (!$result['success']) {
            throw new \RuntimeException(
                $result['message'] ?? 'Scraping failed'
            );
        }

        return [
            'success' => true,
            'http_code' => $result['http_code'],
            'message' => 'Website successfully retrieved.',
            'title' => $result['title'],
            'note' => 'Financial data extraction is the next implementation step.',
        ];
    }

    public function savePrice(
        Asset $asset,
        float $price,
        float $variation = 0,
        float $variationPercent = 0,
        float $volume = 0
    ): MarketPrice {
        $marketPrice = DB::transaction(function () use (
            $asset,
            $price,
            $variation,
            $variationPercent,
            $volume
        ) {
            return MarketPrice::create([
                'asset_id' => $asset->id,
                'price' => $price,
                'variation' => $variation,
                'variation_percent' => $variationPercent,
                'volume' => $volume,
                'captured_at' => now(),
            ]);
        });

        PriceUpdated::dispatch($marketPrice);

        return $marketPrice;
    }

    public function syncBinanceAssets(BinanceService $binance): array
    {
        $cryptocurrencies = [
            'BTCUSDT' => 'Bitcoin',
            'ETHUSDT' => 'Ethereum',
            'BNBUSDT' => 'BNB',
            'SOLUSDT' => 'Solana',
        ];

        $results = [];

        foreach ($cryptocurrencies as $symbol => $name) {
            try {
                $ticker = $binance->get24hrTicker($symbol);

                $asset = Asset::firstOrCreate(
                    ['symbol' => $symbol],
                    [
                        'name' => $name,
                        'exchange' => 'Binance',
                        'sector' => 'Cryptocurrency',
                        'is_active' => true,
                    ]
                );

                $marketPrice = $this->savePrice(
                    $asset,
                    $ticker['price'],
                    $ticker['variation'],
                    $ticker['variation_percent'],
                    $ticker['volume']
                );

                $results[] = [
                    'symbol' => $symbol,
                    'success' => true,
                    'price' => $marketPrice->price,
                    'variation' => $marketPrice->variation,
                    'variation_percent' => $marketPrice->variation_percent,
                    'volume' => $marketPrice->volume,
                    'message' => 'Price successfully saved.',
                ];

            } catch (\Throwable $exception) {
                $results[] = [
                    'symbol' => $symbol,
                    'success' => false,
                    'message' => $exception->getMessage(),
                ];
            }
        }

        $successful = count(array_filter(
            $results,
            fn ($item) => $item['success']
        ));

        return [
            'success' => $successful > 0,
            'source' => 'Binance',
            'total' => count($cryptocurrencies),
            'successful' => $successful,
            'failed' => count($cryptocurrencies) - $successful,
            'results' => $results,
        ];
    }
}