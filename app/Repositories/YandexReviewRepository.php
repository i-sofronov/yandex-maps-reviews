<?php

namespace App\Repositories;

use App\Models\YandexReview;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class YandexReviewRepository
{
    public function save(int $organizationId, array $reviews, int $chunkSize = 100): void
    {
        if (empty($reviews)) {
            return;
        }

        $batchData = [];
        $now = now();

        foreach ($reviews as $review) {
            if (empty($review['external_id'])) {
                throw new RuntimeException('Missing external_id in review data');
            }

            $batchData[] = [
                'yandex_organization_id' => $organizationId,
                'external_id'            => $review['external_id'],
                'person_name'             => $review['person_name'] ?? '',
                'person_phone'            => $review['person_phone'] ?? null,
                'date'                    => $review['date'] ?? null,
                'estimation'               => $review['estimation'] ?? 0,
                'text'                     => $review['text'] ?? '',
                'created_at'               => $now,
                'updated_at'               => $now,
            ];
        }

        $chunks = array_chunk($batchData, $chunkSize);

        foreach ($chunks as $chunk) {
            YandexReview::upsert(
                $chunk,
                ['yandex_organization_id', 'external_id'],
                [
                    'person_name',
                    'person_phone',
                    'date',
                    'estimation',
                    'text',
                    'updated_at',
                ]
            );
        }
    }
}
