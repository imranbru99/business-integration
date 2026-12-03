<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessIntegrationParty extends Model
{
    protected $table = 'b0941_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'owner_name', 'handler_name', 'source_name'];

    protected $casts = [];
}
