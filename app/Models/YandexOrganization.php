<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class YandexOrganization extends Model
{
    protected $fillable = ['user_id', 'link', 'lastUploadedAt'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function yandex_reviews(): HasMany
    {
        return $this->hasMany(YandexReview::class);
    }
}
