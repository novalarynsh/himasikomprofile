<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EventRegistration extends Model
{
    protected $fillable = [
        'event_id', 'name', 'email', 'phone',
        'student_id', 'major', 'semester', 'motivation',
        'status', 'ticket_code',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->ticket_code)) {
                $model->ticket_code = strtoupper(Str::random(3)) . '-' . rand(1000, 9999);
            }
        });
    }
}
