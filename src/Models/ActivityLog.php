<?php

namespace Meraki\Activity\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table;

    protected $fillable = [
        'action',
        'actor_type',
        'actor_id',
        'subject_type',
        'subject_id',
        'description',
        'meta',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table = config('meraki-activity.table', 'activity_logs');
    }
}