<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Provider;
use App\Models\Scopes\ProviderScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Garantia de escopo por prestador (multi-tenant).
 */
trait BelongsToProvider
{
    public static function bootBelongsToProvider(): void
    {
        static::addGlobalScope(new ProviderScope());
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function scopeForProvider(Builder $query, int $providerId): Builder
    {
        return $query->withoutGlobalScope(ProviderScope::class)
            ->where('provider_id', $providerId);
    }

    public function setProvider(Model $model, int $providerId): void
    {
        $model->setAttribute('provider_id', $providerId);
    }
}
