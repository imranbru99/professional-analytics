<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalAnalyticsDiary extends Model
{
    protected $table = 'b0617_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'witness_name', 'minutes_spent', 'happened_on', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
