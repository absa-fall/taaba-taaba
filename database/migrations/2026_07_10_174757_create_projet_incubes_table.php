<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
       Schema::create('projet_incubes', function (Blueprint $table) {
    $table->id();
    $table->string('nom_projet');
    $table->string('porteur');
    $table->text('description');
    $table->text('temoignage')->nullable();
    $table->string('image')->nullable();
    $table->string('secteur')->nullable();
    $table->timestamps();
});
    }

   
    public function down(): void
    {
        Schema::dropIfExists('projet_incubes');
    }
};
