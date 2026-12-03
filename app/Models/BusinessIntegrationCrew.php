<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessIntegrationCrew extends Model
{
    protected $table = 'b0941_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'hired_on', 'active_crew', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
