<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentAgencyDiary extends Model
{
    protected $table = 'b0857_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'entry_body', 'witness_name', 'cost_impact', 'next_step'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2'];
}
