<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laptop_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laptop_type_id')->constrained('laptop_types')->cascadeOnDelete();
            $table->string('label_name')->nullable()->unique();
            $table->string('asset_tag')->unique();
            $table->string('serial_number')->unique();
            $table->boolean('has_charger')->default(true);
            $table->string('status')->default('Standby'); // Standby, Dipinjam - OSCE, Dipinjam - Tendik, In Maintenance, Incomplete, Afkir / Rusak
            $table->text('condition_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laptop_units');
    }
};
