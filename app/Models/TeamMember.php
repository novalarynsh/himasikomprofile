<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeamMember extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'position', 'division', 'nim', 'email', 'phone', 'photo',
        'bio', 'linkedin_url', 'github_url', 'instagram_url', 'period',
        'level', 'is_active', 'sort_order', 'order', 'portal_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'level' => 'integer',
        'sort_order' => 'integer',
        'order' => 'integer',
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)
            ->orderBy('level')
            ->orderBy('sort_order')
            ->orderBy('order');
    }
    public function scopeByPeriod($q, string $p) { return $q->where('period', $p); }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            if (\Illuminate\Support\Str::startsWith($this->photo, ['http://', 'https://'])) {
                return $this->photo;
            }
            return \Illuminate\Support\Facades\Storage::disk('public')->url($this->photo);
        }
        return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 120'%3E%3Crect fill='%23e5e7eb' width='120' height='120'/%3E%3Ccircle fill='%239ca3af' cx='60' cy='46' r='24'/%3E%3Cpath fill='%239ca3af' d='M20 108c0-22.1 17.9-40 40-40s40 17.9 40 40z'/%3E%3C/svg%3E";
    }

    public function getInstagramAttribute(): ?string { return $this->instagram_url; }
    public function getLinkedinAttribute(): ?string { return $this->linkedin_url; }
    public function getGithubAttribute(): ?string { return $this->github_url; }
}
