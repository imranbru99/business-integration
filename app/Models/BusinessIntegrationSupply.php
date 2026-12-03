<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessIntegrationSupply extends Model
{
    protected $table = 'b0941_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'contract_until', 'quality_ok', 'tax_number'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
