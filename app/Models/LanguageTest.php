<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LanguageTest extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'test_type',
        'schedule_date',
        'start_time',
        'end_time',
        'mode',
        'location',
        'quota',
        'registered_count',
        'fee_internal',
        'fee_external',
        'requirements',
        'description',
        'registration_link',
        'thumbnail',
        'status',
        'is_published',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'schedule_date' => 'date',
            'quota' => 'integer',
            'registered_count' => 'integer',
            'fee_internal' => 'integer',
            'fee_external' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    protected function remainingQuota(): Attribute
    {
        return Attribute::get(fn (): int => $this->status === 'full'
            ? 0
            : max(0, $this->quota - $this->registered_count));
    }
}
