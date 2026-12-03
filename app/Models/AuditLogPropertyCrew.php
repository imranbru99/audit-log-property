<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogPropertyCrew extends Model
{
    protected $table = 'b0438_crew';

    protected $fillable = ['station_name', 'review_on', 'emergency_name', 'language_name', 'hours_week', 'active_crew'];

    protected $casts = ['review_on' => 'date', 'active_crew' => 'boolean'];
}
