<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    // Disable default Laravel timestamps because we use the 'timestamp' column from Python
    public $timestamps = false; 

    protected $fillable = [
    'file_path', 
    'access_type', 
    'status', 
    'severity', 
    'timestamp', 
    'user_name', 
    'details'
];
}