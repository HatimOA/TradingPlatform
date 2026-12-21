<?php

namespace App\Console\Commands;

use App\Services\BinanceService;
use App\Services\MarketDataService;
use Illuminate\Console\Command;

class SyncBinancePrices extends Command
{
    protected $signature = 'market:sync-binance';

    protected $description = 'Synchronize cryptocurrency prices from Binance';

    public function handle(
        MarketDataService $marketData,
        BinanceService $binance
    ): int {
        $this->info('Starting Binance synchronization...');

        try {
            $result = $marketData->syncBinanceAssets($binance);

            $rows = [];

            foreach ($result['results'] as $item) {
                $rows[] = [
                    $item['symbol'],
                    $item['success'] ? 'SUCCESS' : 'FAILED',
                    $item['price'] ?? '-',
                    $item['variation_percent'] ?? '-',
                    $item['message'],
                ];
            }

            $this->table(
                [
                    'Symbol',
                    'Status',
                    'Price (USDT)',
                    'Variation (%)',
                    'Message',
                ],
                $rows
            );

            $this->info(
                "Successful: {$result['successful']}/{$result['total']}"
            );

            if ($result['failed'] > 0 || !$result['success']) {
                $this->error('Some Binance assets could not be synchronized.');

                return self::FAILURE;
            }

            $this->info('Binance synchronization completed successfully.');

            return self::SUCCESS;

        } catch (\Throwable $exception) {
            $this->error(
                'Synchronization error: ' . $exception->getMessage()
            );

            report($exception);

            return self::FAILURE;
        }
    }
}