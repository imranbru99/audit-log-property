<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogPropertyParty extends Model
{
    protected $table = 'b0438_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'window_end', 'balance_due', 'condition_note'];

    protected $casts = ['since_on' => 'date', 'window_end' => 'datetime', 'balance_due' => 'decimal:2'];
}
