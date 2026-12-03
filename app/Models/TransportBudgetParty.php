<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBudgetParty extends Model
{
    protected $table = 'b0463_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'reference_code', 'approved_flag', 'sequence_no'];

    protected $casts = ['credit_ok' => 'boolean', 'approved_flag' => 'boolean'];
}
