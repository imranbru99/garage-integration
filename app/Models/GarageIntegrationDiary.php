<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageIntegrationDiary extends Model
{
    protected $table = 'b0764_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'cost_impact', 'next_step', 'diary_note', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}
