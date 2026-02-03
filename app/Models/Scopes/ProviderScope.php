<?php

declare(strict_types=1);

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Escopo global para limitar dados ao prestador autenticado.
 */
class ProviderScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (app()->bound('provider_id')) {
            $builder->where($model->getTable() . '.provider_id', app('provider_id'));
        }
    }
}
