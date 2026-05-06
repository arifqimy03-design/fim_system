<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileInventory extends Model
{
    // Tell Laravel to look at the table you made in phpMyAdmin
    protected $table = 'file_inventory';
    public $timestamps = false; 
}