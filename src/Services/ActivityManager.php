<?php

namespace Meraki\Activity\Services;

use Meraki\Activity\Contracts\ActivityLogger;
use Meraki\Activity\Models\ActivityLog;

class ActivityManager implements ActivityLogger
{
    public function log(
        string  $action,
        ?object $actor   = null,
        ?object $subject = null,
        array   $payload = [],
    ): void {
        if (!config('meraki-activity.enabled', true)) {
            return;
        }

        $actor ??= auth()->user();

        ActivityLog::create([
            'action'       => $action,
            'actor_type'   => $actor ? get_class($actor) : null,
            'actor_id'     => $actor?->id,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->id,
            'payload'      => empty($payload) ? null : $payload,
            'ip_address'   => config('meraki-activity.record_ip', true) ? request()?->ip() : null,
            'user_agent'   => config('meraki-activity.record_user_agent', true) ? request()?->userAgent() : null,
        ]);
    }
}
