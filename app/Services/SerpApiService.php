<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SerpApiService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://serpapi.com/search';

    public function __construct()
    {
        $this->apiKey = config('services.serpapi.api_key', '');
    }

    public function searchAmazon(string $query, int $num = 10): array
    {
        if (empty($this->apiKey)) {
            return ['error' => 'API key de SerpAPI no configurada. Agregá SERPAPI_API_KEY en tu .env'];
        }

        $response = Http::timeout(15)->get($this->baseUrl, [
            'engine' => 'amazon',
            'api_key' => $this->apiKey,
            'amazon_domain' => 'amazon.com',
            'q' => $query,
            'num' => $num,
        ]);

        if ($response->failed()) {
            Log::error('SerpAPI error: ' . $response->body());
            return ['error' => 'Error al consultar Amazon: ' . $response->status()];
        }

        $data = $response->json();

        $results = [];
        foreach ($data['organic_results'] ?? [] as $item) {
            $results[] = [
                'title' => $item['title'] ?? '',
                'link' => $item['link'] ?? '',
                'price' => $item['price'] ?? '',
                'rating' => $item['rating'] ?? '',
                'reviews' => $item['reviews'] ?? '',
                'thumbnail' => $item['thumbnail'] ?? '',
            ];
        }

        return [
            'results' => $results,
            'total' => $data['search_information']['total_results'] ?? count($results),
            'query' => $query,
        ];
    }
}
