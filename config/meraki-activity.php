<?php

return [
    'enabled'           => env('ACTIVITY_ENABLED', true),
    'table'             => 'activity_logs',
    'record_ip'         => env('ACTIVITY_RECORD_IP', true),
    'record_user_agent' => env('ACTIVITY_RECORD_UA', true),
];
