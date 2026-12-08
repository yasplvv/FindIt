<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    public const TYPE_REPORT_APPROVED = 'report_approved';
    public const TYPE_REPORT_REJECTED = 'report_rejected';
    public const TYPE_CLAIM_APPROVED = 'claim_approved';
    public const TYPE_CLAIM_REJECTED = 'claim_rejected';
    public const TYPE_ITEM_RETURNED = 'item_returned';
    public const TYPE_INFO = 'info';

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'is_read',
        'related_report_id',
        'related_claim_id',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'related_report_id');
    }

    public function claim(): BelongsTo
    {
        return $this->belongsTo(Claim::class, 'related_claim_id');
    }
}
