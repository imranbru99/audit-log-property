<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogPropertySupply extends Model
{
    protected $table = 'b0438_supply';

    protected $fillable = ['contact_name', 'contract_until', 'supply_note', 'tax_number', 'currency_code', 'preferred'];

    protected $casts = ['contract_until' => 'date', 'preferred' => 'boolean'];
}
