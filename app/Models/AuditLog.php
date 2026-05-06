<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false; // We use the custom 'timestamp' column
    protected $fillable = [
    'file_path', 'classification', 'access_type', 
    'status', 'date_time', 'user_context', 
    'process_name', 'severity', 'report'
];
}