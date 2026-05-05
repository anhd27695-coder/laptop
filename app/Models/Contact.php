<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'read_at',
        'replied_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'replied_at' => 'datetime',
    ];

    /**
     * Scope for unread contacts
     */
    public function scopeUnread($query)
    {
        return $query->where('status', 'unread');
    }

    /**
     * Scope for read contacts
     */
    public function scopeRead($query)
    {
        return $query->where('status', 'read');
    }

    /**
     * Scope for recent contacts
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Get related notifications (replies from admin)
     */
    public function notifications()
    {
        return $this->hasMany(\App\Models\Notification::class, 'contact_id');
    }

    /**
     * Get related notifications (replies from admin) - backward compatibility
     */
    public function getRelatedNotifications()
    {
        return $this->notifications()->orderBy('created_at', 'desc')->get();
    }

    /**
     * Mark as read
     */
    public function markAsRead()
    {
        $this->update([
            'status' => 'read',
            'read_at' => now(),
        ]);
    }

    /**
     * Mark as replied
     */
    public function markAsReplied()
    {
        $this->update([
            'status' => 'replied',
            'replied_at' => now(),
        ]);
    }

    /**
     * Check if unread
     */
    public function isUnread()
    {
        return $this->status === 'unread';
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'unread' => 'bg-blue-100 text-blue-800',
            'read' => 'bg-gray-100 text-gray-800',
            'replied' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'unread' => 'Chưa đọc',
            'read' => 'Đã đọc',
            'replied' => 'Đã trả lời',
            default => 'Không xác định',
        };
    }
}
