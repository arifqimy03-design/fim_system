<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WatchdogControl extends Model
{
    protected $table = 'watchdog_controls';

    protected $fillable = [
        'service_key',
        'status',
        'pid',
        'process_identity',
        'changed_by',
        'changed_at',
        'started_at',
        'last_heartbeat_at',
        'last_error',
        'resume_verify_pending',
    ];

    protected function casts(): array
    {
        return [
            'pid' => 'integer',
            'changed_by' => 'integer',
            'changed_at' => 'datetime',
            'started_at' => 'datetime',
            'last_heartbeat_at' => 'datetime',
            'resume_verify_pending' => 'boolean',
        ];
    }

    public static function globalState(): self
    {
        return static::firstOrCreate(
            ['service_key' => 'global'],
            [
                'status' => 'STOPPED',
                'resume_verify_pending' => false,
            ]
        );
    }
}
