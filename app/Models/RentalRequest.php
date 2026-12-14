<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'equipment_item_id',
        'request_type',
        'rent_starts_at',
        'rent_ends_at',
        'needs_installation',
        'installation_address',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'rent_starts_at' => 'datetime',
            'rent_ends_at' => 'datetime',
            'needs_installation' => 'boolean',
            'total_price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function equipmentItem(): BelongsTo
    {
        return $this->belongsTo(EquipmentItem::class);
    }
}