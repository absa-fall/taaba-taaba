<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('candidatures', function (Blueprint $table) {
    $table->id();
    $table->foreignId('appel_a_projet_id')->nullable()->constrained()->nullOnDelete();
    $table->string('nom');
    $table->string('prenom');
    $table->string('email');
    $table->string('telephone');
    $table->string('nom_projet');
    $table->text('description_projet');
    $table->string('dossier_projet')->nullable(); 
    $table->string('cv')->nullable();
    $table->enum('statut', ['recue', 'en_cours', 'acceptee', 'refusee'])->default('recue');
    $table->timestamps();
});
    }

    
    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};
