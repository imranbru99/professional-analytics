<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalAnalyticsSupply extends Model
{
    protected $table = 'b0617_supply';

    protected $fillable = ['supplier_name', 'min_order', 'contract_until', 'warehouse_name', 'supply_note', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
