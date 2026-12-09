<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryDocument extends Model
{
    use HasFactory;

    protected $table = 'inventory_documents';

    protected $fillable = [
        'document_number',
        'document_type',
        'document_date',
        'status',
        'created_by',
        'supplier_id',
        'reference',
        'notes',
        'corrects_document_id',
        'correction_reason',
    ];

    protected function casts(): array
    {
        return [
            'document_date' => 'date',
            'posted_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function poster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function correctsDocument(): BelongsTo
    {
        return $this->belongsTo(self::class, 'corrects_document_id');
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(self::class, 'corrects_document_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InventoryDocumentItem::class, 'document_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'document_id');
    }

    public function stockOpnameSessionsAdjusted(): HasMany
    {
        return $this->hasMany(StockOpnameSession::class, 'adjustment_document_id');
    }
}
