<?php

namespace Meraki\Activity\Contracts;

interface ActivityLogger
{
    public function log(
        string  $action,
        ?object $actor = null,
        ?object $subject = null,
        ?string $description = null,
        array   $meta = []
    ): void;
}