<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogPropertyRecord extends Model
{
    protected $table = 'b0438_record';

    protected $fillable = ['property_code', 'address_line', 'available_on', 'keys_ready', 'due_on', 'approved_flag'];

    protected $casts = ['available_on' => 'date', 'keys_ready' => 'boolean', 'due_on' => 'date', 'approved_flag' => 'boolean'];
}
