<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBudgetCash extends Model
{
    protected $table = 'b0463_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'net_amount', 'chase_on', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
