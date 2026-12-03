<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalAnalyticsCrew extends Model
{
    protected $table = 'b0617_crew';

    protected $fillable = ['crew_name', 'hours_week', 'skill_name', 'overtime_ok', 'emergency_name', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
