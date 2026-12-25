<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'news';

    protected $fillable = [
        'category_id', 'title', 'slug', 'excerpt', 'content', 'thumbnail',
        'banner_image', 'author_name', 'author_avatar', 'status', 'is_featured',
        'is_pinned', 'views', 'published_at', 'meta_title', 'meta_description',
        'meta_keywords', 'og_image', 'portal_id', 'portal_source',
    ];

    protected $casts = [
        'is_featured'  => 'boolean',
        'is_pinned'    => 'boolean',
        'published_at' => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where('published_at', '<=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }

    public function scopeLatest($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    // ── Accessors & Mutators ───────────────────────────────────────────────────

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            if (Str::startsWith($this->thumbnail, ['http://', 'https://'])) {
                return $this->thumbnail;
            }
            return \Illuminate\Support\Facades\Storage::disk('public')->url($this->thumbnail);
        }
        return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='600' height='380'%3E%3Crect fill='%231a2e5a' width='600' height='380'/%3E%3Ctext fill='rgba(255,255,255,0.4)' font-family='sans-serif' font-size='18' x='50%25' y='50%25' text-anchor='middle' dy='.35em'%3EBerita HIMASIKOM%3C/text%3E%3C/svg%3E";
    }

    public function getMetaTitleAttribute($value): string
    {
        return $value ?: $this->title;
    }

    public function getMetaDescriptionAttribute($value): string
    {
        return $value ?: Str::limit(strip_tags((string) ($this->excerpt ?: $this->content)), 160);
    }

    public function getOgImageAttribute($value): string
    {
        if ($value) {
            return Str::startsWith($value, ['http://', 'https://'])
                ? $value
                : \Illuminate\Support\Facades\Storage::disk('public')->url($value);
        }

        return $this->thumbnail_url;
    }

    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags((string) $this->content));
        return max(1, (int) ceil($wordCount / 200));
    }

    public function getExcerptShortAttribute(): string
    {
        return Str::limit(strip_tags((string) ($this->excerpt ?: $this->content)), 120);
    }

    public function getAuthorAttribute(): ?string
    {
        return $this->author_name ?: 'Admin HIMASIKOM';
    }

    public function getViewsCountAttribute(): int
    {
        return (int) ($this->views ?? 0);
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    public function incrementViews(): void
    {
        $this->increment('views');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->published_at?->isPast();
    }

    // ── Auto-slug ─────────────────────────────────────────────────────────────

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($news) {
            if (empty($news->slug) && !empty($news->title)) {
                $news->slug = static::generateUniqueSlug((string) $news->title);
            }
            if (empty($news->published_at) && $news->status === 'published') {
                $news->published_at = now();
            }
        });
    }

    public static function generateUniqueSlug(string $title): string
    {
        $slug = Str::slug($title);
        $count = static::where('slug', 'LIKE', "{$slug}%")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }
}
