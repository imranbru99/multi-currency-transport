<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyTransportDiary extends Model
{
    protected $table = 'b0495_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'location_name', 'attachment_ref', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime'];
}
