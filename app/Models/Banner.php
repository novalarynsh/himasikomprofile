<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'subtitle', 'description', 'image_path', 'image_mobile_path',
        'button_text', 'button_url', 'button_style', 'text_position',
        'overlay_color', 'overlay_opacity', 'is_active', 'order', 'start_date', 'end_date', 'portal_id',
    ];

    protected $casts = ['is_active' => 'boolean', 'overlay_opacity' => 'float', 'start_date' => 'datetime', 'end_date' => 'datetime'];

    public function scopeActive($q) {
        return $q->where('is_active', true)
            ->where(fn($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', now()))
            ->where(fn($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', now()))
            ->orderBy('order');
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image_path)) {
            return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1200' height='400'%3E%3Crect fill='%231a2e5a' width='1200' height='400'/%3E%3Ctext fill='rgba(255,255,255,0.4)' font-family='sans-serif' font-size='24' x='50%25' y='50%25' text-anchor='middle' dy='.35em'%3EHIMASIKOM%3C/text%3E%3C/svg%3E";
        }
        if (\Illuminate\Support\Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }
        return \Illuminate\Support\Facades\Storage::disk('public')->url($this->image_path);
    }
}
