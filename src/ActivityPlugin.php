<?php

namespace Meraki\Activity;

use Illuminate\Contracts\Foundation\Application;
use Meraki\Core\Modules\PackageRegistry;

class ActivityPlugin
{
    public function id(): string
    {
        return 'meraki-activity';
    }

    public function name(): string
    {
        return 'Meraki Activity';
    }

    public function version(): string
    {
        return '1.0.0';
    }

    public function description(): string
    {
        return 'Activity logging plugin for the Meraki ecosystem';
    }

    public function register(Application $app): void
    {
        if ($app->bound(PackageRegistry::class)) {
            $app->make(PackageRegistry::class)->register($this->id(), [
                'provider' => ActivityServiceProvider::class,
                'config'   => 'meraki-activity',
                'version'  => $this->version(),
            ]);
        }
    }

    public function boot(Application $app): void {}
}
