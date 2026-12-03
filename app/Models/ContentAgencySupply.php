<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentAgencySupply extends Model
{
    protected $table = 'b0857_supply';

    protected $fillable = ['tax_number', 'currency_code', 'pack_qty', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
