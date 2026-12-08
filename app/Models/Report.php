<?php

namespace App\Models;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Report extends Model
{
    public const TYPE_LOST = 'LOST';
    public const TYPE_FOUND = 'FOUND';

    public const STATUS_PENDING = 'PENDING';
    public const STATUS_APPROVED = 'APPROVED';
    public const STATUS_REJECTED = 'REJECTED';
    public const STATUS_RETURNED = 'RETURNED';
    public const STATUS_ARCHIVED = 'ARCHIVED';

    protected $fillable = [
        'user_id',
        'category_id',
        'type',
        'item_name',
        'description',
        'brand',
        'color',
        'location',
        'report_date',
        'image',
        'additional_details',
        'status',
        'admin_note',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function approvedClaim(): HasOne
    {
        return $this->hasOne(Claim::class)->where('status', Claim::STATUS_APPROVED);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'related_report_id');
    }

    public function scopeApprovedActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeLost(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_LOST);
    }

    public function scopeFound(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_FOUND);
    }

    public function isClaimable(): bool
    {
        if ($this->type !== self::TYPE_FOUND || $this->status !== self::STATUS_APPROVED) {
            return false;
        }

        return ! $this->claims()->where('status', Claim::STATUS_APPROVED)->exists();
    }

    public function hasApprovedClaim(): bool
    {
        return $this->claims()->where('status', Claim::STATUS_APPROVED)->exists();
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaStorage::url($this->image);
    }
}
