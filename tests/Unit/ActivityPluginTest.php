<?php

namespace Meraki\Activity\Tests\Unit;

use Meraki\Activity\ActivityPlugin;
use Meraki\Activity\ActivityServiceProvider;
use Meraki\Core\Modules\PackageRegistry;
use PHPUnit\Framework\TestCase;

class ActivityPluginTest extends TestCase
{
    private ActivityPlugin $plugin;

    protected function setUp(): void
    {
        $this->plugin = new ActivityPlugin();
    }

    public function test_id_returns_meraki_activity(): void
    {
        $this->assertSame('meraki-activity', $this->plugin->id());
    }

    public function test_name_is_not_empty(): void
    {
        $this->assertNotEmpty($this->plugin->name());
    }

    public function test_version_is_not_empty(): void
    {
        $this->assertNotEmpty($this->plugin->version());
    }

    public function test_description_is_not_empty(): void
    {
        $this->assertNotEmpty($this->plugin->description());
    }

    public function test_register_with_package_registry_bound_registers_package(): void
    {
        $registry = new PackageRegistry();

        $app = $this->createMock(\Illuminate\Contracts\Foundation\Application::class);
        $app->method('bound')
            ->with(PackageRegistry::class)
            ->willReturn(true);
        $app->method('make')
            ->with(PackageRegistry::class)
            ->willReturn($registry);

        $this->plugin->register($app);

        $this->assertTrue($registry->has('meraki-activity'));
        $this->assertSame('meraki-activity', $registry->all()['meraki-activity']['config']);
    }

    public function test_register_without_package_registry_does_not_throw(): void
    {
        $app = $this->createMock(\Illuminate\Contracts\Foundation\Application::class);
        $app->method('bound')->willReturn(false);

        $this->expectNotToPerformAssertions();
        $this->plugin->register($app);
    }

    public function test_registered_meta_contains_provider_config_version(): void
    {
        $registry = new PackageRegistry();

        $app = $this->createMock(\Illuminate\Contracts\Foundation\Application::class);
        $app->method('bound')->with(PackageRegistry::class)->willReturn(true);
        $app->method('make')->with(PackageRegistry::class)->willReturn($registry);

        $this->plugin->register($app);

        $meta = $registry->all()['meraki-activity'];
        $this->assertArrayHasKey('provider', $meta);
        $this->assertArrayHasKey('config', $meta);
        $this->assertArrayHasKey('version', $meta);
        $this->assertSame(ActivityServiceProvider::class, $meta['provider']);
    }
}
