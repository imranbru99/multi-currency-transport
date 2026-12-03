<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyTransportParty extends Model
{
    protected $table = 'b0495_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'channel_name', 'quantity_count', 'approved_flag'];

    protected $casts = ['credit_ok' => 'boolean', 'approved_flag' => 'boolean'];
}
