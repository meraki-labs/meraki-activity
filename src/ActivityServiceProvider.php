<?php

namespace Meraki\Activity;


use Illuminate\Support\ServiceProvider;
use Meraki\Activity\Contracts\ActivityLogger;
use Meraki\Activity\Services\ActivityManager;


class ActivityServiceProvider extends ServiceProvider
{
    /**
     * Register function
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/meraki-activity.php', 'meraki-activity');

        $this->app->singleton(ActivityLogger::class, ActivityManager::class);
    }

    /**
     * Boot function
     * @return void
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/meraki-activity.php' => config_path('meraki-activity.php'),
        ], ['meraki-config', 'meraki-activity-config']);


        if (!class_exists('CreateActivityLogsTable')) {
            $this->publishes([
                __DIR__ . '/../database/migrations/create_activity_logs_table.php'
                => database_path('migrations/' . date('Y_m_d_His') . '_create_activity_logs_table.php'),
            ], ['meraki-migrations', 'meraki-activity-migrations']);
        }
    }
}
