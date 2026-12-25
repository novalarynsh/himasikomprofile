<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'title', 'slug', 'description', 'detail', 'thumbnail',
        'banner_image', 'gallery_images', 'tech_stack', 'team_members',
        'project_url', 'github_url', 'demo_url', 'client',
        'start_date', 'end_date', 'status', 'type', 'is_featured',
        'is_active', 'views', 'order', 'award', 'award_level',
        'meta_title', 'meta_description', 'og_image', 'portal_id',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'team_members'   => 'array',
        'is_featured'    => 'boolean',
        'is_active'      => 'boolean',
        'start_date'     => 'date',
        'end_date'       => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', '!=', 'archived');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            if (\Illuminate\Support\Str::startsWith($this->thumbnail, ['http://', 'https://'])) {
                return $this->thumbnail;
            }
            return \Illuminate\Support\Facades\Storage::disk('public')->url($this->thumbnail);
        }
        return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='600' height='380'%3E%3Crect fill='%230f2040' width='600' height='380'/%3E%3Ctext fill='rgba(255,255,255,0.35)' font-family='sans-serif' font-size='18' x='50%25' y='50%25' text-anchor='middle' dy='.35em'%3EProject HIMASIKOM%3C/text%3E%3C/svg%3E";
    }

    public function getTechStackArrayAttribute(): array
    {
        return $this->tech_stack ? array_map('trim', explode(',', $this->tech_stack)) : [];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function incrementViews(): void
    {
        $this->increment('views');
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($project) {
            if (empty($project->slug)) {
                $slug = Str::slug($project->title);
                $count = static::where('slug', 'LIKE', "{$slug}%")->count();
                $project->slug = $count ? "{$slug}-{$count}" : $slug;
            }
        });
    }
}
