<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyTransportRecord extends Model
{
    protected $table = 'b0495_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'due_on', 'external_ref', 'sequence_no'];

    protected $casts = ['delivered' => 'boolean', 'due_on' => 'date'];
}
