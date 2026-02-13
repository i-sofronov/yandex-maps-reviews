<?php

namespace App\Repositories;

use App\Models\YandexOrganization;

class YandexOrganizationRepository
{
    public function updateOrCreateForUser(int $userId, array $attributes)
    {
        return YandexOrganization::updateOrCreate(
            ['user_id' => $userId],
            $attributes
        );
    }
}
