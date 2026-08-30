<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laptop_types', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model_name');
            $table->integer('year');
            $table->text('default_specs')->nullable();
            $table->string('charger_connector');
            $table->integer('charger_wattage');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laptop_types');
    }
};
