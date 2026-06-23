<?php

namespace App\Services;

use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class NotificationService
{
    public function send(User $user, string $title, string $message): SystemNotification
    {
        return SystemNotification::query()->create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'is_read' => false,
        ]);
    }

    /**
     * @return Collection<int, SystemNotification>
     */
    public function sendToRole(string $role, string $title, string $message): Collection
    {
        $users = User::role($role)->get();

        return new Collection($users->map(fn (User $user) => $this->send($user, $title, $message))->all());
    }

    /**
     * @return Collection<int, SystemNotification>
     */
    public function unreadFor(User $user): Collection
    {
        return $user->systemNotifications()
            ->where('is_read', false)
            ->latest()
            ->get();
    }

    public function markAsRead(SystemNotification $notification): SystemNotification
    {
        $notification->forceFill([
            'is_read' => true,
        ])->save();

        return $notification->refresh();
    }
}
