<?php

namespace App\Listeners;

use App\Services\FimSessionTracker;
use Illuminate\Auth\Events\Logout;

/** Closes the fim_sessions row when a user signs out. Laravel finds this listener by itself. */
class EndFimSession
{
    public function __construct(private FimSessionTracker $tracker)
    {
    }

    public function handle(Logout $event): void
    {
        $this->tracker->end(request(), 'logout');
    }
}