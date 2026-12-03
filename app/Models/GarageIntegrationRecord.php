<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageIntegrationRecord extends Model
{
    protected $table = 'b0764_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'handler_name', 'window_start', 'renewal_on'];

    protected $casts = ['due_on' => 'date', 'window_start' => 'datetime', 'renewal_on' => 'date'];
}
