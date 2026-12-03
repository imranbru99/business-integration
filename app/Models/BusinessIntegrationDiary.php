<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessIntegrationDiary extends Model
{
    protected $table = 'b0941_diary';

    protected $fillable = ['entry_title', 'happened_on', 'location_name', 'severity', 'witness_name', 'next_step'];

    protected $casts = ['happened_on' => 'date'];
}
