<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockOpnameSession extends Model
{
    use HasFactory;

    protected $table = 'stock_opname_sessions';

    protected $fillable = [
        'session_number',
        'location_id',
        'snapshot_at',
        'status',
        'created_by',
        'adjustment_document_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'snapshot_at' => 'datetime',
            'posted_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function poster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function adjustmentDocument(): BelongsTo
    {
        return $this->belongsTo(InventoryDocument::class, 'adjustment_document_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(StockOpnameDetail::class, 'session_id');
    }
}
