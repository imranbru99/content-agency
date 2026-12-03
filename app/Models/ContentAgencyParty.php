<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentAgencyParty extends Model
{
    protected $table = 'b0857_party';

    protected $fillable = ['account_name', 'contact_name', 'handler_name', 'window_end', 'source_name', 'sequence_no'];

    protected $casts = ['window_end' => 'datetime'];
}
