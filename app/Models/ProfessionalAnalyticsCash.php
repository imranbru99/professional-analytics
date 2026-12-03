<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalAnalyticsCash extends Model
{
    protected $table = 'b0617_cash';

    protected $fillable = ['money_title', 'tax_amount', 'reference_code', 'receipt_sent', 'currency_code', 'late_fee'];

    protected $casts = ['tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
