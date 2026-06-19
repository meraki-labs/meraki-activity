<?php

namespace Meraki\Activity\Listeners;

use Meraki\Activity\Contracts\ActivityEvent;
use Meraki\Activity\Facades\Activity;

class LogActivityListener
{
    public function handle(ActivityEvent $event): void
    {
        Activity::log(
            $event->action(),
            $event->actor(),
            $event->subject(),
            $event->description(),
            $event->meta()
        );
    }
}