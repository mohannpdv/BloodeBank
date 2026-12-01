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
    {     Schema::create('transfusions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained(); 
            $table->foreignId('blode_unit_id')->constrained();
            $table->dateTime('transfusion_date');
            $table->text('notes');
            $table->timestamps();
        });
    }

        //
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
