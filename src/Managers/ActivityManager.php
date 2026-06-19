<?php

namespace Meraki\Activity\Services;

use Meraki\Activity\Contracts\ActivityLogger;
use Meraki\Activity\Models\ActivityLog;

class ActivityManager implements ActivityLogger
{
    public function log(
        string  $action,
        ?object $actor = null,
        ?object $subject = null,
        ?string $description = null,
        array   $meta = []
    ): void
    {
        if (!config('meraki-activity.enabled')) {
            return;
        }

        ActivityLog::create([
            'action' => $action,
            'actor_type' => $actor ? get_class($actor) : null,
            'actor_id' => $actor->id ?? null,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject->id ?? null,
            'description' => $description,
            'meta' => $meta,
            'ip_address' => config('meraki-activity.record_ip') ? request()->ip() : null,
            'user_agent' => config('meraki-activity.record_user_agent') ? request()->userAgent() : null,
        ]);
    }
}