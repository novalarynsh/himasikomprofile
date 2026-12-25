<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Program extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'slug', 'short_name', 'description', 'detail',
        'thumbnail', 'division', 'pic_name', 'start_date', 'end_date',
        'status', 'frequency', 'period', 'participant_count', 'is_featured',
        'is_active', 'order', 'meta_title', 'meta_description', 'portal_id',
    ];

    protected $casts = [
        'is_featured'       => 'boolean',
        'is_active'         => 'boolean',
        'start_date'        => 'date',
        'end_date'          => 'date',
        'participant_count' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            if (Str::startsWith($this->thumbnail, ['http://', 'https://'])) {
                return $this->thumbnail;
            }
            return \Illuminate\Support\Facades\Storage::disk('public')->url($this->thumbnail);
        }
        return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='600' height='380'%3E%3Crect fill='%231a2e5a' width='600' height='380'/%3E%3Ctext fill='rgba(255,255,255,0.35)' font-family='sans-serif' font-size='18' x='50%25' y='50%25' text-anchor='middle' dy='.35em'%3EProgram Kerja%3C/text%3E%3C/svg%3E";
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'planned'   => 'Direncanakan',
            'ongoing'   => 'Berjalan',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default     => 'Unknown',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'planned'   => 'warning',
            'ongoing'   => 'primary',
            'completed' => 'success',
            'cancelled' => 'danger',
            default     => 'secondary',
        };
    }

    public function getStatusHexAttribute(): string
    {
        return match ($this->status) {
            'planned'   => '#d97706',
            'ongoing'   => '#1a2e5a',
            'completed' => '#10b981',
            'cancelled' => '#dc2626',
            default     => '#6b7280',
        };
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($program) {
            if (empty($program->slug)) {
                $slug = Str::slug($program->name);
                $count = static::where('slug', 'LIKE', "{$slug}%")->count();
                $program->slug = $count ? "{$slug}-{$count}" : $slug;
            }
        });
    }
}
