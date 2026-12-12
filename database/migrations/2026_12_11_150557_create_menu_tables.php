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
    Schema::create('categories', function (Blueprint $t) {
        $t->id();
        $t->string('nom', 100)->unique();
        $t->unsignedTinyInteger('ordre');
    });
    Schema::create('plats', function (Blueprint $t) {
        $t->id();
        $t->string('nom', 60);
        $t->string('description', 150)->default('');
        $t->decimal('prix', 8, 2);
        $t->string('photo')->nullable();
        $t->boolean('disponible')->default(true);
        $t->foreignId('categorie_id')->constrained('categories');
        $t->unique(['categorie_id', 'nom']);   // same name forbidden in the same category
    });
}
public function down(): void
{
    Schema::dropIfExists('plats');
    Schema::dropIfExists('categories');
}
};
