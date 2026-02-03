<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Inventário de riscos (base para PGR).
 */
class RiskInventory extends Model
{
    use BelongsToProvider;
    use SoftDeletes;

    protected $fillable = [
        'provider_id',
        'company_id',
        'status',
        'prepared_by',
        'approved_by',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(RiskInventoryItem::class);
    }
}
