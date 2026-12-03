<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0617_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->unsignedInteger('min_order')->default(0);
            $table->date('contract_until')->nullable();
            $table->string('warehouse_name');
            $table->text('supply_note')->nullable();
            $table->string('tax_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0617_supply');
    }
};
