<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'icon',
        'read',
        'link',
    ];

    protected $casts = [
        'read' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the notification.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead()
    {
        $this->update(['read' => true]);
    }

    /**
     * Get icon class based on type.
     */
    public function getIconAttribute($value)
    {
        if ($value) {
            return $value;
        }

        return match($this->type) {
            'participant' => 'fas fa-user-plus',
            'ticket' => 'fas fa-ticket-alt',
            'event' => 'fas fa-calendar-check',
            'system' => 'fas fa-bell',
            default => 'fas fa-bell',
        };
    }

    /**
     * Get time ago in French.
     */
    public function getTimeAgoAttribute()
    {
        $diff = now()->diffInMinutes($this->created_at);
        
        if ($diff < 1) {
            return 'À l\'instant';
        } elseif ($diff < 60) {
            return "Il y a {$diff} minute" . ($diff > 1 ? 's' : '');
        } elseif ($diff < 1440) {
            $hours = floor($diff / 60);
            return "Il y a {$hours} heure" . ($hours > 1 ? 's' : '');
        } else {
            $days = floor($diff / 1440);
            return "Il y a {$days} jour" . ($days > 1 ? 's' : '');
        }
    }
}
