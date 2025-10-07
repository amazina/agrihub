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
        Schema::table('farmers', function (Blueprint $table) {
            // Make some fields nullable for simpler registration
            $table->string('cell')->nullable()->change();
            $table->string('village')->nullable()->change();
            $table->decimal('farm_size', 8, 2)->nullable()->change();
            $table->string('primary_crop')->nullable()->change();
            $table->year('farming_since')->nullable()->change();
            $table->string('national_id')->nullable()->change();
            $table->date('date_of_birth')->nullable()->change();
            $table->enum('gender', ['male', 'female'])->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            // Revert fields back to not nullable
            $table->string('cell')->nullable(false)->change();
            $table->string('village')->nullable(false)->change();
            $table->decimal('farm_size', 8, 2)->nullable(false)->change();
            $table->string('primary_crop')->nullable(false)->change();
            $table->year('farming_since')->nullable(false)->change();
            $table->string('national_id')->nullable(false)->change();
            $table->date('date_of_birth')->nullable(false)->change();
            $table->enum('gender', ['male', 'female'])->nullable(false)->change();
        });
    }
};