<?php

namespace App\Services\Parsers;

use Symfony\Component\DomCrawler\Crawler;

class YandexMapsParser
{
    public function parse(string $html): array
    {
        $crawler = new Crawler($html);

        return [
            'rating' => $this->extractTotalRating($crawler),
            'reviews' => $this->extractReviews($crawler),
            'pagination' => $this->extractPagination($crawler),
        ];
    }

    private function extractPagination(Crawler $crawler): array
    {
        $pages = [];
        $crawler->filter('.seo-pagination-view li a')->each(function (Crawler $node) use (&$pages) {
            $href = $node->attr('href');
            $pageNum = trim($node->text());
            if (is_numeric($pageNum)) {
                $pages[] = [
                    'page' => (int)$pageNum,
                    'url' => $href ?: null
                ];
            }
        });

        $currentPage = 1;
        $totalPages = 1;

        if (!empty($pages)) {
            $totalPages = max(array_column($pages, 'page'));

            foreach ($pages as $page) {
                if ($page['url'] === null) {
                    $currentPage = $page['page'];
                    break;
                }
            }
        }

        return [
            'current' => $currentPage,
            'total' => $totalPages
        ];
    }

    private function extractTotalRating(Crawler $crawler): ?float
    {
        $ratingNode = $crawler->filter('.business-summary-rating-badge-view__rating');

        if ($ratingNode->count()) {
            $ratingText = '';
            $ratingNode->children()->each(function (Crawler $child) use (&$ratingText) {
                if ($child->attr('class') && str_contains($child->attr('class'), 'a11y-hidden')) {
                    return;
                }
                $ratingText .= trim($child->text());
            });
            if ($ratingText !== '') {
                $rating = str_replace(',', '.', $ratingText);
                return (float) $rating;
            }
        }
        return null;
    }

    private function extractReviews(Crawler $crawler): array
    {
        $reviews = [];

        $crawler->filter('.business-review-view')->each(function (Crawler $node) use (&$reviews) {
            $reviewId = $node->attr('aria-posinset');
            $reviews[] = [
                'review_id' => $reviewId,
                'person_name' => $this->extractAuthor($node),
                'person_phone' => null,
                'date' => $this->extractDate($node),
                'rating' => $this->extractRating($node),
                'text' => $this->extractText($node)
            ];
        });

        return $reviews;
    }

    private function extractAuthor(Crawler $node): ?string
    {
        $nameNode = $node->filter('.business-review-view__author-name span[itemprop="name"]');
        if ($nameNode->count()) {
            return trim($nameNode->text());
        }
        return null;
    }

    private function extractDate(Crawler $node): ?string
    {
        $dateNode = $node->filter('.business-review-view__date span');
        if ($dateNode->count()) {
            return trim($dateNode->text());
        }
        return null;
    }

    private function extractRating(Crawler $node): float
    {
        $stars = $node->filter('.business-rating-badge-view__stars .business-rating-badge-view__star');
        if ($stars->count() === 0) {
            return 0.0;
        }

        $rating = 0.0;
        $stars->each(function (Crawler $star) use (&$rating) {
            $class = $star->attr('class');
            if (str_contains($class, '_half')) {
                $rating += 0.5;
            } elseif (!str_contains($class, '_empty')) {
                $rating += 1.0;
            }
        });
        return $rating;
    }

    private function extractText(Crawler $node): ?string
    {
        $textNode = $node->filter('.business-review-view__body');
        if ($textNode->count() === 0) {
            return null;
        }

        $html = $textNode->html();

        $html = preg_replace('/<div class="business-review-view__expand">.*?<\/div>/s', '', $html);
        $text = strip_tags($html);
        $text = preg_replace('/\s+/', ' ', $text);
        return trim($text) ?: null;
    }
}
