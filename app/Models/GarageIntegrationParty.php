<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageIntegrationParty extends Model
{
    protected $table = 'b0764_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'balance_due', 'external_ref', 'source_name'];

    protected $casts = ['due_on' => 'date', 'balance_due' => 'decimal:2'];
}
