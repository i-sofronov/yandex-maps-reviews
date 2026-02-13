<?php

namespace App\Services\Collectors;

use App\Http\Clients\YandexMapsClient;
use App\Services\Api\YandexMapsApi;
use App\Services\Parsers\YandexMapsParser;
use Illuminate\Support\Collection;
use function collect;

class YandexMapsReviewsCollector
{
    private YandexMapsApi $apiService;
    private YandexMapsParser $parser;

    public function __construct(
        YandexMapsApi $client,
        YandexMapsParser $parser
    )
    {
        $this->apiService = $client;
        $this->parser = $parser;
    }

    public function collect(string $url, int $delay = 500): Collection
    {
        $allReviews = collect();
        $page = 1;
        $totalPages = null;

        do {
            $html = $this->apiService->fetchReviewsPage($url);

            $parsed = $this->parser->parse($html);

            if($page === 1){
                $totalPages = $parsed['pagination']['total'];
            }

            foreach($parsed['reviews'] as $review){
                $review['page'] = $page;
                $allReviews->push($review);
            }

            $page++;

            if($delay > 0 && $page <= $totalPages){
                usleep($delay);
            }
        } while($page <= $totalPages);

        return $allReviews;
    }
}
