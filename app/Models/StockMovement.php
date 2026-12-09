<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockMovement extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $table = 'stock_movements';

    protected $fillable = [
        'document_id',
        'item_id',
        'location_id',
        'serial_number_id',
        'movement_type',
        'quantity_delta',
        'occurred_at',
        'actor_id',
    ];

    protected function casts(): array
    {
        return [
            'quantity_delta' => 'decimal:4',
            'occurred_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(InventoryDocument::class, 'document_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function serialNumber(): BelongsTo
    {
        return $this->belongsTo(SerialNumber::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function stockBalancesAsLastMovement(): HasMany
    {
        return $this->hasMany(StockBalance::class, 'last_movement_id');
    }
}
