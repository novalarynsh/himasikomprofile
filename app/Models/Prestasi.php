<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Prestasi extends Model
{
    use SoftDeletes;

    protected $table = 'prestasi';

    protected $fillable = [
        'title', 'slug', 'description', 'thumbnail',
        'event_name', 'level', 'achievement', 'organizer',
        'participant_name', 'year', 'event_date',
        'is_active', 'is_featured', 'sort_order', 'portal_id',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'is_featured'=> 'boolean',
        'event_date' => 'date',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Accessors
    public function getThumbnailUrlAttribute(): string
    {
        if (!$this->thumbnail) {
            return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='300'%3E%3Crect fill='%231a2e5a' width='400' height='300'/%3E%3Ctext fill='rgba(255,255,255,0.4)' font-family='sans-serif' font-size='14' x='50%25' y='50%25' text-anchor='middle' dy='.35em'%3EPrestasi%3C/text%3E%3C/svg%3E";
        }
        if (Str::startsWith($this->thumbnail, ['http://', 'https://'])) {
            return $this->thumbnail;
        }
        return Storage::disk('public')->url($this->thumbnail);
    }

    public function getLevelBadgeColorAttribute(): string
    {
        return match(strtolower($this->level ?? '')) {
            'internasional' => '#7c3aed',
            'nasional'      => '#dc2626',
            'provinsi'      => '#d97706',
            'regional'      => '#2563eb',
            default         => '#64748b',
        };
    }

    // Auto slug
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title) . '-' . time();
            }
        });
    }
}
