<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessIntegrationRecord extends Model
{
    protected $table = 'b0941_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'finished', 'reference_code', 'owner_name'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'finished' => 'boolean'];
}
