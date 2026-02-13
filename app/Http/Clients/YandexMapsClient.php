<?php

namespace App\Http\Clients;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use http\Exception\RuntimeException;

class YandexMapsClient
{
    private Client $httpClient;

    public function __construct()
    {
        $this->httpClient = new Client([
            'timeout' => 30
        ]);
    }


    public function getReviewsPage(string $url): string
    {
        try{
            $response = $this->httpClient->get($url . '?tab=reviews');

            return $response->getBody()->getContents();
        }
        catch(GuzzleException $e){
            throw new RuntimeException("Ошибка при запросе к Яндекс.Карты " . $e->getMessage(), 0, $e);
        }
    }
}
