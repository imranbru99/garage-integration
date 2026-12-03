<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageIntegrationCash extends Model
{
    protected $table = 'b0764_cash';

    protected $fillable = ['reference_code', 'money_note', 'issued_on', 'due_on', 'tax_amount', 'money_state'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
