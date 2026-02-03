<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\BelongsToProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Evidências ligadas a PGR e inventário.
 */
class Evidence extends Model
{
    use BelongsToProvider;
    use SoftDeletes;

    protected $fillable = [
        'provider_id',
        'pgr_document_id',
        'document_id',
        'description',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function pgrDocument(): BelongsTo
    {
        return $this->belongsTo(PgrDocument::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
