<?php

namespace Meraki\Activity\Listeners;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Meraki\Activity\Facades\Activity;

class LogAuthActivityListener
{
    private const EVENT_ACTIONS = [
        Login::class         => 'auth.login',
        Logout::class        => 'auth.logout',
        Registered::class    => 'auth.registered',
        PasswordReset::class => 'auth.password-reset',
        Verified::class      => 'auth.email-verified',
        Lockout::class       => 'auth.lockout',
    ];

    public function handle(object $event): void
    {
        $action = self::EVENT_ACTIONS[$event::class] ?? null;
        if ($action === null) {
            return;
        }

        // Lockout event has $credentials instead of $user
        $user = isset($event->user) ? $event->user : null;

        Activity::log($action, actor: $user, subject: $user);
    }
}
