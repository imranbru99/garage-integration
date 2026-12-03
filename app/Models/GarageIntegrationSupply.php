<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageIntegrationSupply extends Model
{
    protected $table = 'b0764_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'contract_until', 'quality_ok', 'warehouse_name', 'currency_code'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
