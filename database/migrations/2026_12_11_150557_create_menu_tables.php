<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crée les tables du menu : catégories et plats
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100)->unique();
            $table->unsignedTinyInteger('ordre');
        });

        Schema::create('plats', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 60);
            $table->string('description', 150)->default('');
            $table->decimal('prix', 8, 2);
            $table->string('photo')->nullable();
            $table->boolean('disponible')->default(true);
            $table->foreignId('categorie_id')->constrained('categories');
            $table->unique(['categorie_id', 'nom']); // même nom interdit dans la même catégorie
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plats');
        Schema::dropIfExists('categories');
    }
};
