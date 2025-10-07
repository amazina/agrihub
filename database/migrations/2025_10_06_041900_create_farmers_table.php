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
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->string('district');
            $table->string('sector');
            $table->string('cell');
            $table->string('village');
            $table->decimal('farm_size', 8, 2);
            $table->string('primary_crop');
            $table->text('secondary_crops')->nullable();
            $table->year('farming_since');
            $table->string('national_id')->unique();
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female']);
            $table->boolean('verified')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};