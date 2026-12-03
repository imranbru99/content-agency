<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentAgencyRecord extends Model
{
    protected $table = 'b0857_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'due_on', 'location_name', 'sequence_no'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'due_on' => 'date'];
}
