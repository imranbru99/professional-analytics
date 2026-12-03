<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalAnalyticsRecord extends Model
{
    protected $table = 'b0617_record';

    protected $fillable = ['matter_code', 'client_name', 'window_start', 'balance_due', 'external_ref', 'source_name'];

    protected $casts = ['window_start' => 'datetime', 'balance_due' => 'decimal:2'];
}
