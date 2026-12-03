<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceSalonCrew extends Model
{
    protected $table = 'b0719_crew';

    protected $fillable = ['role_title', 'hired_on', 'hours_week', 'station_name', 'emergency_name', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
