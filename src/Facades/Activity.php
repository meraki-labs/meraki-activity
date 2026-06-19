<?php

namespace Meraki\Activity\Facades;

use Illuminate\Support\Facades\Facade;
use \Meraki\Activity\Contracts\ActivityLogger;

class Activity extends Facade
{
    /**
     * Facade Accessor
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return ActivityLogger::class;
    }
}