<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laptop_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laptop_model_id')->constrained('laptop_models')->onDelete('cascade');
            $table->foreignId('charger_type_id')->constrained('charger_types')->onDelete('cascade');
            $table->string('asset_tag')->unique();
            $table->string('serial_number')->unique();
            $table->string('status')->default('Standby'); // e.g. Standby, Dipinjam - OSCE, Dipinjam - Tendik, In Maintenance, Incomplete, Afkir / Rusak
            $table->text('condition_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laptop_units');
    }
};
