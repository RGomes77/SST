<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Empresa cliente atendida pelo prestador.
 */
class Company extends Model
{
    use BelongsToProvider;
    use SoftDeletes;

    protected $fillable = [
        'provider_id',
        'name',
        'document',
        'cnae',
        'risk_grade',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function establishments(): HasMany
    {
        return $this->hasMany(Establishment::class);
    }
}
