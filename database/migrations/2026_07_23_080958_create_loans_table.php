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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrower_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('borrower_name');
            $table->string('department');
            $table->string('activity_type'); // Ujian OSCE, Tendik, dsb.
            $table->string('event_name');
            $table->dateTime('start_date');
            $table->dateTime('expected_return_date');
            $table->dateTime('actual_return_date')->nullable();
            $table->string('status')->default('Pending Approval'); // Pending Approval, Active, Completed, Incomplete
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
