<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class YandexReview extends Model
{
    protected $fillable = ['text', 'yandex_organization_id', 'person_name', 'person_phone', 'estimation', 'date', 'external_id'];

    public function yandex_organization(): BelongsTo
    {
        return $this->belongsTo(YandexOrganization::class);
    }
}
