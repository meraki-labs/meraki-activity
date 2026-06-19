<?php

namespace Meraki\Activity\Listeners;

use Meraki\Activity\Contracts\ActivityEvent;
use Meraki\Activity\Facades\Activity;

class LogActivityEventListener
{
    public function handle(ActivityEvent $event): void
    {
        Activity::log(
            $event->action(),
            actor:   $event->actor(),
            subject: $event->subject(),
            payload: $event->payload(),
        );
    }
}
