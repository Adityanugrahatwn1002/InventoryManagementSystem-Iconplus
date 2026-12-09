<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class InventoryDocumentItem extends Model
{
    use HasFactory;

    protected $table = 'inventory_document_items';

    protected $fillable = [
        'document_id',
        'line_no',
        'item_id',
        'unit_id',
        'source_location_id',
        'destination_location_id',
        'quantity',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'line_no' => 'integer',
            'quantity' => 'decimal:4',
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

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function sourceLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'source_location_id');
    }

    public function destinationLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    public function serialNumbers(): BelongsToMany
    {
        return $this->belongsToMany(SerialNumber::class, 'inventory_document_item_serials', 'document_item_id', 'serial_number_id')
            ->withTimestamps();
    }
}
