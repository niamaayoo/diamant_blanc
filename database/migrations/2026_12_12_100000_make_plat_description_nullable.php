<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // La description devient facultative (NULL autorisé)
    public function up(): void
    {
        Schema::table('plats', function (Blueprint $table) {
            $table->string('description', 150)->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        Schema::table('plats', function (Blueprint $table) {
            $table->string('description', 150)->default('')->nullable(false)->change();
        });
    }
};
