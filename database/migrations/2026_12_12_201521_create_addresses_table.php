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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->update('cascade');
            $table->string('recipient_name')->nullable()->comment('Name of the person receiving the package');
            $table->integer('phone')->nullable()->comment('Phone number for the recipient');
            $table->string('city')->nullable()->comment('City of the address');
            $table->string('street')->nullable()->comment('Street address');
            $table->string('postal_code')->nullable()->comment('Postal code of the address');
            $table->boolean('is_default')->default(false)->comment('Indicates if this is the default address for the user');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
