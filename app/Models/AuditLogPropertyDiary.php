<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogPropertyDiary extends Model
{
    protected $table = 'b0438_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'location_name', 'closed_flag', 'entry_body'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
