<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'program_id', 'title', 'caption', 'image_path', 'thumbnail_path',
        'type', 'video_url', 'event_name', 'event_date', 'photographer',
        'is_active', 'is_featured', 'order', 'portal_id',
    ];

    protected $casts = [
        'is_active' => 'boolean', 'is_featured' => 'boolean', 'event_date' => 'date',
    ];

    public function program() { return $this->belongsTo(Program::class); }

    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('order')->orderBy('created_at', 'desc'); }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image_path)) {
            return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='800' height='600'%3E%3Crect fill='%231a2e5a' width='800' height='600'/%3E%3Ctext fill='rgba(255,255,255,0.4)' font-family='sans-serif' font-size='20' x='50%25' y='50%25' text-anchor='middle' dy='.35em'%3EGaleri HIMASIKOM%3C/text%3E%3C/svg%3E";
        }
        if (\Illuminate\Support\Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }
        return \Illuminate\Support\Facades\Storage::disk('public')->url($this->image_path);
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (!empty($this->thumbnail_path)) {
            if (\Illuminate\Support\Str::startsWith($this->thumbnail_path, ['http://', 'https://'])) {
                return $this->thumbnail_path;
            }
            return \Illuminate\Support\Facades\Storage::disk('public')->url($this->thumbnail_path);
        }
        return $this->image_url;
    }
}
