<?php

namespace Meraki\Activity;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\ServiceProvider;
use Meraki\Activity\Contracts\ActivityEvent;
use Meraki\Activity\Contracts\ActivityLogger;
use Meraki\Activity\Listeners\LogActivityEventListener;
use Meraki\Activity\Listeners\LogAuthActivityListener;
use Meraki\Activity\Services\ActivityManager;

class ActivityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/meraki-activity.php', 'meraki-activity');

        $this->app->singleton(ActivityLogger::class, ActivityManager::class);

        (new ActivityPlugin())->register($this->app);
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/meraki-activity.php' => config_path('meraki-activity.php'),
        ], ['meraki-config', 'meraki-activity-config']);

        if (!class_exists('CreateActivityLogsTable')) {
            $this->publishes([
                __DIR__.'/../database/migrations/create_activity_logs_table.php'
                    => database_path('migrations/'.date('Y_m_d_His').'_create_activity_logs_table.php'),
            ], ['meraki-migrations', 'meraki-activity-migrations']);
        }

        $this->app['events']->listen(
            [Login::class, Logout::class, Registered::class,
             PasswordReset::class, Verified::class, Lockout::class],
            LogAuthActivityListener::class,
        );

        $this->app['events']->listen(ActivityEvent::class, LogActivityEventListener::class);

        (new ActivityPlugin())->boot($this->app);
    }
}
