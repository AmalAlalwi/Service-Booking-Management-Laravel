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
        Schema::table('slots', function (Blueprint $table) {
            // Change the enum to include 'C' for completed status
            $table->enum('status', ['A', 'U', 'B', 'C'])->default('A')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('slots', function (Blueprint $table) {
            // Revert back to original enum values
            $table->enum('status', ['A', 'U', 'B'])->default('A')->change();
        });
    }
};
