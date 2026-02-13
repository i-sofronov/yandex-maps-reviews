<?php

namespace App\Services\Api;

use App\Http\Clients\YandexMapsClient;

class YandexMapsApi
{
    private YandexMapsClient $client;

    public function __construct(
        YandexMapsClient $client
    )
    {
        $this->client = $client;
    }

    public function fetchReviewsPage(string $url){
        return $this->client->getReviewsPage($url);
    }
}
