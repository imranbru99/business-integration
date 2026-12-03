<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessIntegrationCash extends Model
{
    protected $table = 'b0941_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'method_name', 'currency_code', 'money_note'];

    protected $casts = ['issued_on' => 'date'];
}
