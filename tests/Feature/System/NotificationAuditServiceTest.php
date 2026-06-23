<?php

namespace Tests\Feature\System;

use App\Models\User;
use App\Services\AuditLogService;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationAuditServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_can_be_sent_and_marked_as_read(): void
    {
        $user = User::factory()->create();
        $service = app(NotificationService::class);

        $notification = $service->send($user, 'Pengajuan Disetujui', 'Pengajuan magang Anda disetujui.');

        $this->assertFalse($notification->is_read);
        $this->assertTrue($user->systemNotifications()->whereKey($notification->id)->exists());
        $this->assertCount(1, $service->unreadFor($user));

        $notification = $service->markAsRead($notification);

        $this->assertTrue($notification->is_read);
        $this->assertCount(0, $service->unreadFor($user));
    }

    public function test_audit_log_can_be_recorded(): void
    {
        $user = User::factory()->create();

        $auditLog = app(AuditLogService::class)->record(
            $user,
            'pengajuan.approved',
            'Admin menyetujui pengajuan magang.',
        );

        $this->assertSame($user->id, $auditLog->user_id);
        $this->assertSame('pengajuan.approved', $auditLog->action);
    }
}
