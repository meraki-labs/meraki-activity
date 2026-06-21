<?php

namespace Meraki\Activity\Tests\Feature;

use Illuminate\Config\Repository as ConfigRepository;
use Meraki\Activity\ActivityServiceProvider;
use Meraki\Activity\Contracts\ActivityLogger;
use Meraki\Activity\Services\ActivityManager;
use Meraki\Core\CoreServiceProvider;
use Meraki\Core\Modules\PackageRegistry;
use Orchestra\Testbench\TestCase;

class ActivityServiceProviderTest extends TestCase
{
    // Scenario B: meraki-core + meraki-activity
    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, ActivityServiceProvider::class];
    }

    // Scenario A: chỉ meraki-activity, không có meraki-core
    public function test_activity_logger_binds_without_meraki_core(): void
    {
        $app = new \Illuminate\Foundation\Application();
        $app->singleton('config', fn() => new ConfigRepository([]));

        (new ActivityServiceProvider($app))->register();

        $this->assertInstanceOf(ActivityManager::class, $app->make(ActivityLogger::class));
    }

    public function test_package_registry_has_meraki_activity_when_core_present(): void
    {
        $registry = $this->app->make(PackageRegistry::class);
        $this->assertTrue($registry->has('meraki-activity'));
    }

    public function test_activity_logger_still_binds_with_meraki_core(): void
    {
        $this->assertInstanceOf(ActivityManager::class, $this->app->make(ActivityLogger::class));
    }

    public function test_registered_meta_has_correct_config_key(): void
    {
        $meta = $this->app->make(PackageRegistry::class)->all()['meraki-activity'];
        $this->assertSame('meraki-activity', $meta['config']);
    }
}
