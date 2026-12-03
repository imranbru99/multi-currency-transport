<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyTransportCrew extends Model
{
    protected $table = 'b0495_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'overtime_ok', 'badge_code', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
