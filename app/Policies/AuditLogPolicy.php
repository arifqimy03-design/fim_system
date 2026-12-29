<?php

namespace App\Policies;

use App\Models\User;

class AuditLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isApproved() && ($user->isAdmin() || $user->isStaff());
    }

    public function viewSystemWide(User $user): bool
    {
        return $user->isApproved() && $user->isAdmin();
    }

    public function viewForensics(User $user, object $log): bool
    {
        if (! $user->isApproved()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $classification = strtoupper((string) ($log->classification ?? 'BASIC'));
        if (in_array($classification, ['GOLD', 'CRITICAL'], true)) {
            return false;
        }

        $severity = strtoupper((string) ($log->severity ?? 'NORMAL'));
        if ($severity === 'CRITICAL') {
            return false;
        }

        return isset($log->assigned_to) && (int) $log->assigned_to === (int) $user->id;
    }

    public function exportReport(User $user, string $scope = 'scoped'): bool
    {
        if (! $user->isApproved()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->isStaff() && in_array($scope, ['scoped', 'assigned'], true);
    }
}
