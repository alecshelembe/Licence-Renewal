<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('user_id'); // Auto-incrementing primary key
            $table->string('username')->nullable(); // Password hash (from the registration form)
            $table->string('first_name')->nullable(); // First name (from the registration form)
            $table->string('last_name')->nullable(); // Last name (from the registration form)
            $table->string('id_number')->nullable(); // ID number (from the registration form)
            $table->string('email')->unique(); // Unique email (from the registration form)
            $table->string('phone_number', 15)->nullable(); // Phone number (adjusted max length for a phone number)
            $table->string('password')->nullable(); // Password hash (from the registration form)
            $table->boolean('is_active')->default(true); // Active status (default true)
            $table->timestamps(); // CreatedAt and UpdatedAt columns
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
