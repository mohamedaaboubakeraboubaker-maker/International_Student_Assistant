<?php

namespace Tests\Feature\Database;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NotificationDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_notifications_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('notifications'));

        $this->assertTrue(Schema::hasColumns('notifications', [
            'id',
            'user_id',
            'title',
            'body',
            'type',
            'read_at',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_notification_belongs_to_user(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $notification = Notification::create([
            'user_id' => $user->id,
            'title' => 'Application Updated',
            'body' => 'Your application status has changed to in review.',
            'type' => 'application_status',
        ]);

        $this->assertTrue($notification->user->is($user));
        $this->assertTrue($user->notifications->contains($notification));
    }

    public function test_notification_can_store_read_timestamp(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ASSISTANT,
        ]);

        $notification = Notification::create([
            'user_id' => $user->id,
            'title' => 'New Assignment',
            'body' => 'A new student has been assigned to you.',
            'type' => 'assignment',
            'read_at' => '2026-05-09 15:00:00',
        ]);

        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'read_at' => '2026-05-09 15:00:00',
        ]);
    }
}
