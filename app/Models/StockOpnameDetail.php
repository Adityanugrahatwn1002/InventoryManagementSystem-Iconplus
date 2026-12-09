<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpnameDetail extends Model
{
    use HasFactory;

    protected $table = 'stock_opname_details';

    protected $fillable = [
        'session_id',
        'item_id',
        'serial_number_id',
        'snapshot_quantity',
        'counted_quantity',
        'variance',
        'reason',
        'counted_by',
    ];

    protected function casts(): array
    {
        return [
            'serial_number_key' => 'integer',
            'snapshot_quantity' => 'decimal:4',
            'counted_quantity' => 'decimal:4',
            'variance' => 'decimal:4',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(StockOpnameSession::class, 'session_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function serialNumber(): BelongsTo
    {
        return $this->belongsTo(SerialNumber::class);
    }

    public function countedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'counted_by');
    }
}
