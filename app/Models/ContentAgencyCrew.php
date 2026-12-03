<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentAgencyCrew extends Model
{
    protected $table = 'b0857_crew';

    protected $fillable = ['skill_name', 'overtime_ok', 'crew_note', 'language_name', 'hourly_rate', 'hours_week'];

    protected $casts = ['overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
