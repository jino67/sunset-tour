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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categorie_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('titre');
            $table->string('slug')->unique();
            // Chapô / accroche (sert d'extrait dans les cartes et de meta description).
            $table->string('chapo', 500)->nullable();
            // Corps de l'article : HTML produit par l'éditeur WYSIWYG (Trix).
            $table->longText('contenu')->nullable();
            $table->string('image')->nullable();
            // Temps de lecture en minutes, recalculé automatiquement à l'enregistrement.
            $table->unsignedInteger('temps_lecture')->default(1);
            $table->string('auteur')->nullable();
            $table->boolean('a_la_une')->default(false);
            $table->boolean('publie')->default(false);
            $table->dateTime('date_publication')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
