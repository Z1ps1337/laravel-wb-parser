<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WbApiService
{
    protected string $baseUrl;
    protected string $key;

    public function __construct()
    {
        $this->baseUrl = config('services.wb.url', env('WB_API_URL'));
        $this->key = config('services.wb.key', env('WB_API_KEY'));
    }

    //Получает все данные с эндпоинта с обработкой пагинации
     
    public function getData(string $endpoint, array $params = []): array
    {
        $params['key'] = $this->key;
        $page = 1;
        $limit = 500;
        $allData = [];

        do {
            $params['page'] = $page;
            $params['limit'] = $limit;

            $url = $this->baseUrl . $endpoint;

            $response = Http::timeout(60)
                ->get($url, $params);

            if (!$response->successful()) {
                Log::error("WB API Error [{$endpoint}]: " . $response->status() . " - " . $response->body());
                break;
            }

            $data = $response->json();

            if (empty($data) || !is_array($data)) {
                break;
            }

            $allData = array_merge($allData, $data);

            $page++;

        } while (count($data) >= $limit);   // продолжаем, пока возвращается полная страница

        return $allData;
    }
}