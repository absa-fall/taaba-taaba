<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
       Schema::create('appel_a_projets', function (Blueprint $table) {
    $table->id();
    $table->string('titre');
    $table->string('slug')->unique();
    $table->text('description');
    $table->date('date_debut');
    $table->date('date_limite');
    $table->boolean('actif')->default(true);
    $table->timestamps();
});
    }

    
    public function down(): void
    {
        Schema::dropIfExists('appel_a_projets');
    }
};
