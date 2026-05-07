<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',   // Added
        'status', // Added
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Helper to check if Admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Helper to check if Staff
    public function isStaff()
    {
        return $this->role === 'staff';
    }
}