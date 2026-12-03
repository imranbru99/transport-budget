<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportBudgetCrew extends Model
{
    protected $table = 'b0463_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'station_name', 'review_on', 'emergency_name'];

    protected $casts = ['review_on' => 'date'];
}
