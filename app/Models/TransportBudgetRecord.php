<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBudgetRecord extends Model
{
    protected $table = 'b0463_record';

    protected $fillable = ['budget_name', 'period_label', 'actual_amt', 'trip_cost', 'money_amount', 'approved_flag'];

    protected $casts = ['actual_amt' => 'decimal:2', 'trip_cost' => 'decimal:2', 'money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
