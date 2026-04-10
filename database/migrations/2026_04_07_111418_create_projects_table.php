<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->foreignId('client_id')->constrained()->cascadeOnDelete();
        $table->string('titre');
        $table->integer('heures_contrat')->default(0);
        $table->decimal('taux_horaire', 8, 2)->default(0);
        $table->date('date_debut')->nullable();
        $table->date('date_fin')->nullable();
        $table->timestamps();
    });
}
};
