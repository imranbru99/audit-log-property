<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0438_supply', function (Blueprint $table) {
            $table->id();
            $table->string('contact_name');
            $table->date('contract_until')->nullable();
            $table->text('supply_note')->nullable();
            $table->string('tax_number');
            $table->string('currency_code');
            $table->boolean('preferred')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0438_supply');
    }
};
