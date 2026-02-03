<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Item do inventário de riscos, mantendo histórico de parâmetros.
 */
class RiskInventoryItem extends Model
{
    use BelongsToProvider;
    use SoftDeletes;

    protected $fillable = [
        'provider_id',
        'risk_inventory_id',
        'risk_id',
        'existing_controls',
        'recommended_controls',
        'severity',
        'probability',
        'exposure',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(RiskInventory::class, 'risk_inventory_id');
    }

    public function risk(): BelongsTo
    {
        return $this->belongsTo(Risk::class);
    }
}
