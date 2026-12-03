<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBudgetSupply extends Model
{
    protected $table = 'b0463_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'lead_days', 'min_order', 'currency_code'];

    protected $casts = [];
}
