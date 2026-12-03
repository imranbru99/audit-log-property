<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogPropertyCash extends Model
{
    protected $table = 'b0438_cash';

    protected $fillable = ['currency_code', 'late_fee', 'tax_amount', 'method_name', 'money_state', 'chase_on'];

    protected $casts = ['late_fee' => 'decimal:2', 'tax_amount' => 'decimal:2', 'chase_on' => 'date'];
}
