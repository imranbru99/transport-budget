<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBudgetDiary extends Model
{
    protected $table = 'b0463_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'minutes_spent', 'next_step', 'diary_note'];

    protected $casts = ['happened_on' => 'date'];
}
