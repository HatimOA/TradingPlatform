<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketController;
use App\Http\Controllers\TradingController;
use App\Http\Controllers\WalletController;
use App\Services\WebScrapingService;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| TRADING PLATFORM - DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/', [TradingController::class, 'dashboard'])
    ->name('trading.dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/wallet', [WalletController::class, 'show'])
        ->name('wallet.show');
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| MARKET DATA ROUTES
|--------------------------------------------------------------------------
*/

// Display market assets
Route::get('/market/assets', [MarketController::class, 'index'])
    ->name('market.assets');

// Retrieve candlestick data from external API
Route::get('/market/klines', [MarketController::class, 'klines'])
    ->name('market.klines');

Route::get('/market/price', [MarketController::class, 'price'])
    ->name('market.price');
// Scrape financial market data
Route::post('/market/scrape', [MarketController::class, 'scrape'])
    ->name('market.scrape');

/*
|--------------------------------------------------------------------------
| TRADING ORDERS ROUTES
|--------------------------------------------------------------------------
*/

// Create a buy or sell order
Route::post('/trading/orders', [TradingController::class, 'storeOrder'])
    ->middleware('auth')
    ->name('trading.orders.store');

/*
|--------------------------------------------------------------------------
| TEST CURL - HTTPS AND SSL CERTIFICATE
|--------------------------------------------------------------------------
*/

Route::get('/test-curl', function () {

    $ch = curl_init(
        'https://www.casablanca-bourse.com/node'
    );

    curl_setopt_array($ch, [

        CURLOPT_RETURNTRANSFER => true,

        // CA Certificate
        CURLOPT_CAINFO => 'C:/xampp/php/extras/ssl/cacert-test.pem',

        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_TIMEOUT => 60,

        CURLOPT_FOLLOWLOCATION => true,

        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,

        CURLOPT_USERAGENT => 'TradingPlatform/1.0',

    ]);

    $body = curl_exec($ch);

    $result = [

        'test' => 'CURL HTTPS',

        'php_version' => PHP_VERSION,

        'curl_version' => curl_version()['version'],

        'ssl_version' => curl_version()['ssl_version'],

        'http_code' => curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        ),

        'error_number' => curl_errno($ch),

        'error' => curl_error($ch),

        'response_received' => $body !== false,

        'response_length' => $body !== false
            ? strlen($body)
            : 0,

    ];

    curl_close($ch);

    return response()->json($result);

});

/*
|--------------------------------------------------------------------------
| TEST WEB SCRAPING - LARAVEL SERVICE
|--------------------------------------------------------------------------
*/

Route::get('/test-scraper', function (
    WebScrapingService $scraper
) {

    $result = $scraper->scrape(
        'https://www.casablanca-bourse.com/node'
    );

    return response()->json([

        'test' => 'Laravel Web Scraping',

        'url' => 'https://www.casablanca-bourse.com/node',

        'result' => $result,

    ]);

});
