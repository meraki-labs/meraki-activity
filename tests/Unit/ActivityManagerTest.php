<?php

namespace Meraki\Activity\Tests\Unit;

use Meraki\Activity\ActivityServiceProvider;
use Meraki\Activity\Contracts\ActivityLogger;
use Meraki\Activity\Services\ActivityManager;
use Orchestra\Testbench\TestCase;

class ActivityManagerTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [ActivityServiceProvider::class];
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
    }

    public function test_log_creates_activity_log_when_enabled(): void
    {
        config(['meraki-activity.enabled' => true]);

        $manager = $this->app->make(ActivityLogger::class);
        $manager->log('user.login', null, null, []);

        $this->assertDatabaseHas('activity_logs', ['action' => 'user.login']);
    }

    public function test_log_does_not_create_when_disabled(): void
    {
        config(['meraki-activity.enabled' => false]);

        $manager = $this->app->make(ActivityLogger::class);
        $manager->log('user.disabled', null, null, []);

        $this->assertDatabaseMissing('activity_logs', ['action' => 'user.disabled']);
    }

    public function test_log_records_actor_and_subject(): void
    {
        config(['meraki-activity.enabled' => true, 'meraki-activity.record_ip' => false]);

        $actor = (object)['id' => 42];
        $subject = (object)['id' => 7];

        $this->app->make(ActivityLogger::class)->log('post.publish', $actor, $subject);

        $this->assertDatabaseHas('activity_logs', [
            'actor_id'   => 42,
            'subject_id' => 7,
            'action'     => 'post.publish',
        ]);
    }
}
