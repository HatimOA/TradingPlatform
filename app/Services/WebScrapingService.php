<?php

namespace App\Services;

use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpClient\HttpClient;

class WebScrapingService
{
    public function scrape(string $url): array
    {
        try {

            $client = HttpClient::create([
                'timeout' => 60,
                'verify_peer' => true,
                'verify_host' => true,
                'cafile' => 'C:/xampp/php/extras/ssl/cacert-test.pem',
                'headers' => [
                    'User-Agent' => 'TradingPlatform/1.0'
                ],
            ]);

            $response = $client->request('GET', $url);

            $statusCode = $response->getStatusCode();
            $html = $response->getContent();

            $crawler = new Crawler($html);

            $title = $crawler->filter('title')->count() > 0
                ? $crawler->filter('title')->text()
                : 'Titre introuvable';

            return [
                'success' => true,
                'http_code' => $statusCode,
                'url' => $url,
                'title' => $title,
                'html_length' => strlen($html),
                'message' => 'Scraping réussi',
            ];

        } catch (\Throwable $e) {

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'error_type' => get_class($e),
            ];
        }
    }
}


