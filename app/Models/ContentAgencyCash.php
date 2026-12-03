<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentAgencyCash extends Model
{
    protected $table = 'b0857_cash';

    protected $fillable = ['reference_code', 'chase_on', 'approved_flag', 'money_note', 'due_on', 'tax_amount'];

    protected $casts = ['chase_on' => 'date', 'approved_flag' => 'boolean', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
