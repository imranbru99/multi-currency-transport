<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyTransportSupply extends Model
{
    protected $table = 'b0495_supply';

    protected $fillable = ['supplier_name', 'item_name', 'preferred', 'contract_until', 'quality_ok', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
