<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageIntegrationCrew extends Model
{
    protected $table = 'b0764_crew';

    protected $fillable = ['emergency_name', 'shift_name', 'hourly_rate', 'hours_week', 'review_on', 'overtime_ok'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
