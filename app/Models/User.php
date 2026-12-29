<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'two_factor_enabled',
        'role',
        'status',
        'approval_token',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'approval_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_enabled' => 'boolean',
        ];
    }

    public function hasTwoFactorEnabled(): bool
    {
        return (bool) $this->two_factor_enabled;
    }

    public function isAdmin(): bool
    {
        return strtolower((string) $this->role) === 'admin';
    }

    public function isStaff(): bool
    {
        return strtolower((string) $this->role) === 'staff';
    }

    public function normalizedStatus(): string
    {
        return strtolower((string) ($this->status ?? 'pending'));
    }

    public function isApproved(): bool
    {
        return $this->normalizedStatus() === 'approved';
    }

    public function isSuspended(): bool
    {
        return $this->normalizedStatus() === 'suspended';
    }

    public function isRejected(): bool
    {
        return $this->normalizedStatus() === 'rejected';
    }
}