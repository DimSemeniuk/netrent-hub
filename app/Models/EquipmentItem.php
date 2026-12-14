<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EquipmentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'created_by',
        'title',
        'slug',
        'description',
        'capacity',
        'rental_price',
        'is_purchasable',
        'purchase_price',
        'stock_quantity',
        'is_installable',
        'installation_price',
        'starts_at',
        'ends_at',
        'status',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'rental_price' => 'decimal:2',
            'purchase_price' => 'decimal:2',
            'installation_price' => 'decimal:2',
            'is_purchasable' => 'boolean',
            'is_installable' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function rentalRequests(): HasMany
    {
        return $this->hasMany(RentalRequest::class);
    }

    public function activeRequests(): HasMany
    {
        return $this->hasMany(RentalRequest::class)
            ->where('status', 'active')
            ->where('request_type', 'rental');
    }

    public function activePurchaseRequests(): HasMany
    {
        return $this->hasMany(RentalRequest::class)
            ->where('status', 'active')
            ->where('request_type', 'purchase');
    }

    public function availableSpotsCount(): int
    {
        $activeCount = $this->active_requests_count ?? $this->activeRequests()->count();

        return max(0, (int) $this->capacity - (int) $activeCount);
    }

    public function availableStockCount(): int
    {
        $purchasedCount = $this->active_purchase_requests_count ?? $this->activePurchaseRequests()->count();

        return max(0, (int) $this->stock_quantity - (int) $purchasedCount);
    }
}