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
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('slug')->unique();
            // Date de la soirée (facultative) : pilote le tri et l'affichage public.
            $table->date('date_evenement')->nullable();
            $table->text('description')->nullable();
            // Chemin (relatif à media/images/) de la photo de couverture ;
            // à défaut, la 1re photo de l'album fait office de couverture.
            $table->string('couverture')->nullable();
            $table->foreignId('croisiere_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('publie')->default(false);
            $table->unsignedInteger('ordre')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
