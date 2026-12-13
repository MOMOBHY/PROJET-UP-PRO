<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rup_id')->constrained('rups');
            $table->foreignId('cours_id')->constrained('cours');
            $table->dateTime('date_ouverture');
            $table->dateTime('date_fermeture');
            $table->string('statut')->default('ouverte');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
