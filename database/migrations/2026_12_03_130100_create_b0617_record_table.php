<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0617_record', function (Blueprint $table) {
            $table->id();
            $table->string('matter_code');
            $table->string('client_name');
            $table->dateTime('window_start')->nullable();
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->string('external_ref');
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0617_record');
    }
};
