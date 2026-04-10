<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->foreignId('project_id')->constrained()->cascadeOnDelete();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('titre');
        $table->text('description')->nullable();
        $table->string('statut')->default('nouveau');
        $table->string('priorite')->default('moyenne');
        $table->string('type')->default('inclus'); // 'inclus' ou 'facturable'
        $table->decimal('temps_estime', 5, 2)->nullable();
        $table->timestamps();
    });
}
};
