<?php

namespace Tests\Feature\System;

use App\Enums\UserRole;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationAuditRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_mark_own_notification_as_read(): void
    {
        $user = User::factory()->create();
        $notification = SystemNotification::query()->create([
            'user_id' => $user->id,
            'title' => 'Info',
            'message' => 'Pesan notifikasi.',
            'is_read' => false,
        ]);

        $this->actingAs($user)
            ->patch(route('notifications.read', $notification))
            ->assertRedirect(route('notifications.index'));

        $this->assertTrue($notification->refresh()->is_read);
    }

    public function test_user_cannot_mark_other_users_notification_as_read(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $notification = SystemNotification::query()->create([
            'user_id' => $otherUser->id,
            'title' => 'Info',
            'message' => 'Pesan notifikasi.',
            'is_read' => false,
        ]);

        $this->actingAs($user)
            ->patch(route('notifications.read', $notification))
            ->assertForbidden();

        $this->assertFalse($notification->refresh()->is_read);
    }

    public function test_admin_can_access_audit_log_page(): void
    {
        $this->seed();

        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $admin->assignRole(UserRole::Admin->value);

        $this->actingAs($admin)
            ->get(route('admin.audit-log.index'))
            ->assertOk()
            ->assertSee('Audit Log');
    }
}
