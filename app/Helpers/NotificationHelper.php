<?php

namespace App\Helpers;

use App\Models\Notification;
use App\Models\User;

class NotificationHelper
{
    /**
     * Create a notification for a user.
     */
    public static function create($userId, $type, $title, $message, $icon = null, $link = null)
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'link' => $link,
        ]);
    }

    /**
     * Notify when a new participant registers for an event.
     */
    public static function notifyNewParticipant($userId, $eventName)
    {
        return self::create(
            $userId,
            'participant',
            'Nouveau participant',
            "Un nouvel utilisateur s'est inscrit à votre événement \"{$eventName}\"",
            'fas fa-user-plus',
            route('events.index')
        );
    }

    /**
     * Notify when a ticket is sold.
     */
    public static function notifyTicketSold($userId, $eventName)
    {
        return self::create(
            $userId,
            'ticket',
            'Billet vendu',
            "Un nouveau billet a été vendu pour l'événement \"{$eventName}\"",
            'fas fa-ticket-alt',
            route('creator.tickets')
        );
    }

    /**
     * Notify when an event is published.
     */
    public static function notifyEventPublished($userId, $eventName)
    {
        return self::create(
            $userId,
            'event',
            'Événement publié',
            "Votre événement \"{$eventName}\" a été publié avec succès",
            'fas fa-calendar-check',
            route('events.index')
        );
    }

    /**
     * Notify when an event is cancelled.
     */
    public static function notifyEventCancelled($userId, $eventName)
    {
        return self::create(
            $userId,
            'event',
            'Événement annulé',
            "Votre événement \"{$eventName}\" a été annulé",
            'fas fa-calendar-times',
            route('events.index')
        );
    }
}
