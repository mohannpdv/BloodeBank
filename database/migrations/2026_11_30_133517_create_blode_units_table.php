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
        Schema::create('blode_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->constrained(); 
            $table->foreignId('blode_type_id')->constrained();
            $table->integer('quantity_ml');
            $table->enum('status',['available','reserved','used']);
            $table->date('expiry_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blode_units');
    }
};
