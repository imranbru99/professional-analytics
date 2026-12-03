<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalAnalyticsParty extends Model
{
    protected $table = 'b0617_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'priority_band', 'balance_due', 'sequence_no'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
