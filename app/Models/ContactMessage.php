<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactMessage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'ip_address', 'user_agent', 'status', 'admin_notes', 'read_at', 'replied_at'];
    protected $casts = ['read_at' => 'datetime', 'replied_at' => 'datetime'];

    public function markAsRead(): void { $this->update(['status' => 'read', 'read_at' => now()]); }
    public function scopeUnread($q) { return $q->where('status', 'unread'); }
}
