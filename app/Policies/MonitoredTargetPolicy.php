<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MonitoredTargetPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isApproved() && ($user->isAdmin() || $user->isStaff());
    }

    public function view(User $user, object $target): bool
    {
        if (! $user->isApproved()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if (! $user->isStaff()) {
            return false;
        }

        $classification = strtoupper((string) ($target->classification ?? 'BASIC'));
        if (in_array($classification, ['GOLD', 'CRITICAL'], true)) {
            return false;
        }

        return $this->isAssignedToStaff($user, $target);
    }

    public function manageCritical(User $user): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }

    public function uploadBasic(User $user, ?object $target = null): bool
    {
        if (! $user->isApproved()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if (! $user->isStaff()) {
            return false;
        }

        if (! $target) {
            return true;
        }

        $classification = strtoupper((string) ($target->classification ?? 'BASIC'));
        if (in_array($classification, ['GOLD', 'CRITICAL'], true)) {
            return false;
        }

        return $this->isAssignedToStaff($user, $target);
    }

    public function updateOrDelete(User $user, object $target): bool
    {
        if (! $user->isApproved()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $classification = strtoupper((string) ($target->classification ?? 'BASIC'));
        if (in_array($classification, ['GOLD', 'CRITICAL'], true)) {
            return false;
        }

        return false;
    }

    private function isAssignedToStaff(User $user, object $target): bool
    {
        if (isset($target->assigned_to) && (int) $target->assigned_to === (int) $user->id) {
            return true;
        }

        if (isset($target->user_id) && (int) $target->user_id === (int) $user->id) {
            return true;
        }

        if (
            isset($target->id)
            && Schema::hasTable('monitored_target_assignments')
        ) {
            return DB::table('monitored_target_assignments')
                ->where('target_id', $target->id)
                ->where('user_id', $user->id)
                ->exists();
        }

        return false;
    }
}
