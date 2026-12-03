<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteBanner extends Model
{
    protected $fillable = [
        'type',
        'title',
        'description',
        'image',
        'cta_label',
        'cta_link',
        'active_from',
        'active_until',
        'is_enabled',
        'scheduled_at',
        'delay_seconds',
        'show_frequency',
        'show_pages',
    ];

    protected $casts = [
        'active_from'  => 'datetime',
        'active_until' => 'datetime',
        'scheduled_at' => 'datetime',
        'is_enabled'   => 'boolean',
    ];

    /** @return array<string,mixed>|null */
    public static function getActiveFixed(): ?array
    {
        $banner = static::activeQuery('fixed')->first();
        if (! $banner) return null;

        return [
            'title'       => $banner->title,
            'description' => $banner->description,
            'cta_label'   => $banner->cta_label,
            'cta_link'    => $banner->cta_link,
            'date_start'  => $banner->active_from?->toDateString(),
            'date_end'    => $banner->active_until?->toDateString(),
        ];
    }

    /** @return array<string,mixed>|null */
    public static function getActiveModal(): ?array
    {
        $banner = static::activeQuery('modal')->first();
        if (! $banner) return null;

        return [
            'id'             => $banner->id,
            'title'          => $banner->title,
            'description'    => $banner->description,
            'image'          => $banner->image ? Storage::url($banner->image) : null,
            'cta_label'      => $banner->cta_label,
            'cta_link'       => $banner->cta_link,
            'delay_seconds'  => $banner->delay_seconds ?? 3,
            'show_frequency' => $banner->show_frequency ?? 'once',
            'show_pages'     => $banner->show_pages ?? 'all',
        ];
    }

    private static function activeQuery(string $type): \Illuminate\Database\Eloquent\Builder
    {
        $now = now();
        return static::where('type', $type)
            ->where(fn ($q) => $q
                ->where('is_enabled', true)
                ->orWhere(fn ($q2) => $q2
                    ->whereNotNull('scheduled_at')
                    ->where('scheduled_at', '<=', $now)
                )
            )
            ->where(fn ($q) => $q->whereNull('active_from')->orWhere('active_from', '<=', $now))
            ->where(fn ($q) => $q->whereNull('active_until')->orWhere('active_until', '>=', $now))
            ->orderByDesc('active_from');
    }
}
