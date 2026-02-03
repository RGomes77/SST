<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Setores dentro de um estabelecimento.
 */
class Sector extends Model
{
    use BelongsToProvider;
    use SoftDeletes;

    protected $fillable = [
        'provider_id',
        'establishment_id',
        'name',
        'description',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function establishment(): BelongsTo
    {
        return $this->belongsTo(Establishment::class);
    }

    public function jobFunctions(): HasMany
    {
        return $this->hasMany(JobFunction::class);
    }
}
