<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SerialNumber extends Model
{
    use HasFactory;

    protected $table = 'serial_numbers';

    protected $fillable = [
        'item_id',
        'serial_number',
        'status',
        'location_id',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function inventoryDocumentItems(): BelongsToMany
    {
        return $this->belongsToMany(InventoryDocumentItem::class, 'inventory_document_item_serials', 'serial_number_id', 'document_item_id')
            ->withTimestamps();
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function stockOpnameDetails(): HasMany
    {
        return $this->hasMany(StockOpnameDetail::class);
    }
}
