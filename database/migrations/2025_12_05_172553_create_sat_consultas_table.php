<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
    //     Schema::create('sat_consultas', function (Blueprint $table) {
    //         $table->id();
    //         $table->timestamps();
    //     });
    // }

    public function up(): void
{
    Schema::create('sat_consultas', function (Blueprint $table) {
        $table->id();
        $table->string('email');
        $table->string('nit_solicitante');
        $table->json('nits');
        $table->text('token')->nullable();
        $table->json('respuesta')->nullable();
        $table->string('status')->default('OK'); // OK / ERROR / PENDING
        $table->text('error_msg')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sat_consultas');
    }
};
