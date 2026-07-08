<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FatSecretService
{
    protected string $clientId;
    protected string $clientSecret;
    protected string $tokenUrl = 'https://oauth.fatsecret.com/connect/token';
    protected string $apiUrl = 'https://platform.fatsecret.com/rest/server.api';

    public function __construct()
    {
        $this->clientId = config('services.fatsecret.client_id', '');
        $this->clientSecret = config('services.fatsecret.client_secret', '');
    }

    protected function getAccessToken(): string
    {
        return Cache::remember('fatsecret_access_token', 3000, function () {
            $response = Http::asForm()->post($this->tokenUrl, [
                'grant_type' => 'client_credentials',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'scope' => 'basic',
            ]);

            if ($response->failed()) {
                Log::error('FatSecret token error: ' . $response->body());
                throw new \Exception('Error al obtener token de FatSecret: ' . $response->status());
            }

            return $response->json('access_token');
        });
    }

    public function searchFoods(string $query, int $maxResults = 10): array
    {
        if (empty($this->clientId) || empty($this->clientSecret)) {
            return ['error' => 'Credenciales de FatSecret no configuradas. Agregá FATSECRET_CLIENT_ID y FATSECRET_CLIENT_SECRET en tu .env'];
        }

        try {
            $token = $this->getAccessToken();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }

        $response = Http::withToken($token)->get($this->apiUrl, [
            'method' => 'foods.search.v3',
            'format' => 'json',
            'search_expression' => $query,
            'max_results' => $maxResults,
        ]);

        if ($response->failed()) {
            Log::error('FatSecret API error: ' . $response->body());
            return ['error' => 'Error al consultar FatSecret: ' . $response->status()];
        }

        $data = $response->json();
        $foods = $data['foods']['food'] ?? [];

        if (isset($foods['food_id'])) {
            $foods = [$foods];
        }

        $results = [];
        foreach ($foods as $food) {
            $results[] = [
                'id' => $food['food_id'] ?? '',
                'name' => $food['food_name'] ?? '',
                'type' => $food['food_type'] ?? '',
                'brand' => $food['brand_name'] ?? '',
                'description' => $food['food_description'] ?? '',
                'calories' => $this->extractValue($food['food_description'] ?? '', 'Calorías'),
                'fat' => $this->extractValue($food['food_description'] ?? '', 'Grasa'),
                'carbs' => $this->extractValue($food['food_description'] ?? '', 'Carbohidratos'),
                'protein' => $this->extractValue($food['food_description'] ?? '', 'Proteína'),
                'thumbnail' => $food['food_image'] ?? '',
            ];
        }

        return [
            'results' => $results,
            'query' => $query,
            'total' => $data['foods']['total_results'] ?? count($results),
        ];
    }

    public function getFoodDetails(string $foodId): array
    {
        if (empty($this->clientId) || empty($this->clientSecret)) {
            return ['error' => 'Credenciales de FatSecret no configuradas.'];
        }

        try {
            $token = $this->getAccessToken();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }

        $response = Http::withToken($token)->get($this->apiUrl, [
            'method' => 'food.get.v3',
            'format' => 'json',
            'food_id' => $foodId,
        ]);

        if ($response->failed()) {
            Log::error('FatSecret food detail error: ' . $response->body());
            return ['error' => 'Error al obtener detalle del alimento.'];
        }

        $food = $response->json('food') ?? [];

        $servings = [];
        foreach ($food['servings']['serving'] ?? [] as $serving) {
            $servings[] = [
                'id' => $serving['serving_id'] ?? '',
                'description' => $serving['serving_description'] ?? '',
                'calories' => $serving['calories'] ?? '',
                'fat' => $serving['fat'] ?? '',
                'carbohydrate' => $serving['carbohydrate'] ?? '',
                'protein' => $serving['protein'] ?? '',
                'fiber' => $serving['fiber'] ?? '',
            ];
        }

        return [
            'id' => $food['food_id'] ?? '',
            'name' => $food['food_name'] ?? '',
            'brand' => $food['brand_name'] ?? '',
            'type' => $food['food_type'] ?? '',
            'servings' => $servings,
            'thumbnail' => $food['food_image'] ?? '',
        ];
    }

    protected function extractValue(string $description, string $label): string
    {
        if (empty($description)) return '';

        preg_match('/' . $label . ':([\d.]+)/', $description, $matches);
        return $matches[1] ?? '';
    }
}
