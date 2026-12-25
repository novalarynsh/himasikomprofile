<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'description', 'requirements', 'thumbnail',
        'location', 'location_url', 'type', 'status',
        'start_date', 'end_date', 'registration_open', 'registration_close',
        'max_participants', 'is_free', 'price', 'contact_person', 'contact_wa',
        'is_active', 'is_featured', 'sort_order', 'portal_id',
    ];

    protected $casts = [
        'is_active'         => 'boolean',
        'is_featured'       => 'boolean',
        'is_free'           => 'boolean',
        'start_date'        => 'datetime',
        'end_date'          => 'datetime',
        'registration_open' => 'datetime',
        'registration_close'=> 'datetime',
    ];

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->whereIn('status', ['upcoming', 'open'])
                     ->where('start_date', '>=', now());
    }

    public function scopeDone($query)
    {
        return $query->where('status', 'done')
                     ->orWhere('end_date', '<', now());
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (!$this->thumbnail) {
            return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='600' height='340'%3E%3Crect fill='%231a2e5a' width='600' height='340'/%3E%3Ctext fill='rgba(255,255,255,0.3)' font-family='sans-serif' font-size='18' x='50%25' y='50%25' text-anchor='middle' dy='.35em'%3EEvent%3C/text%3E%3C/svg%3E";
        }
        if (Str::startsWith($this->thumbnail, ['http://', 'https://'])) {
            return $this->thumbnail;
        }
        return Storage::disk('public')->url($this->thumbnail);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'upcoming' => 'Segera Hadir',
            'open'     => 'Pendaftaran Dibuka',
            'closed'   => 'Pendaftaran Ditutup',
            'done'     => 'Selesai',
            default    => 'Unknown',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'upcoming' => '#f59e0b',
            'open'     => '#10b981',
            'closed'   => '#ef4444',
            'done'     => '#6b7280',
            default    => '#6b7280',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'seminar'  => 'Seminar',
            'workshop' => 'Workshop',
            'lomba'    => 'Lomba',
            'webinar'  => 'Webinar',
            default    => 'Kegiatan',
        };
    }

    public function getIsRegistrationOpenAttribute(): bool
    {
        if ($this->status !== 'open') return false;
        $now = now();
        if ($this->registration_open && $now->lt($this->registration_open)) return false;
        if ($this->registration_close && $now->gt($this->registration_close)) return false;
        return true;
    }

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
