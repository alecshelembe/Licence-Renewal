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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Ensure it matches users table
            $table->string('registration_number')->unique(); // Unique license plate number
            $table->string('make'); // Vehicle brand (Toyota, Ford, etc.)
            $table->string('model'); // Vehicle model (Corolla, Ranger, etc.)
            $table->string('year', 4); // Year of manufacture
            $table->string('color')->nullable(); // Vehicle color
            $table->string('vin')->unique(); // Vehicle Identification Number
            $table->string('engine_number')->unique(); // Unique engine number
            $table->enum('status', ['active', 'inactive'])->default('active'); // Status of the vehicle
            $table->timestamps();

            // Explicitly define foreign key reference
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
