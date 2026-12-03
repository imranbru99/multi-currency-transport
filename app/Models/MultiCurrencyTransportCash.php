<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyTransportCash extends Model
{
    protected $table = 'b0495_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'chase_on', 'receipt_sent', 'late_fee'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
