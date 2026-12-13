<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EquipmentItem extends Model
{
    protected $fillable = [
        'category_id',
        'created_by',
        'title',
        'slug',
        'description',
        'starts_at',
        'ends_at',
        'capacity',
        'image_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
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
        return $this->hasMany(RentalRequest::class)->where('status', 'active');
    }

    public function availableSpotsCount(): int
    {
        $activeCount = $this->activeRequests_count ?? $this->activeRequests()->count();

        return max(0, (int) $this->capacity - (int) $activeCount);
    }
}