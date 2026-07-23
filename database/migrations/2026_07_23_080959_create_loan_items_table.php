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
        Schema::create('loan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans')->onDelete('cascade');
            $table->foreignId('laptop_unit_id')->constrained('laptop_units')->onDelete('cascade');
            $table->boolean('has_charger_checkout')->default(true);
            $table->boolean('has_charger_checkin')->nullable();
            $table->boolean('has_bag_checkout')->default(true);
            $table->boolean('has_bag_checkin')->nullable();
            $table->text('checkout_notes')->nullable();
            $table->text('checkin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_items');
    }
};
