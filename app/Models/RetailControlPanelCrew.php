<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailControlPanelCrew extends Model
{
    protected $table = 'b0080_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'phone_no', 'hired_on', 'station_name', 'badge_code'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
