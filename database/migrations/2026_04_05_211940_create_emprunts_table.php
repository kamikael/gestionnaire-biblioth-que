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
        Schema::create('emprunts', function (Blueprint $table) {
            $table->id();
             $table->enum("status", ["en_cours", "retourne"]);
            $table->foreignId("livre_id")->constrained("livres")->onDelete("cascade");
            $table->foreignId("lecteur_id")->constrained("emprunts")->onDelete("cascade");  
            
            $table->dateTime("date_retour")->nullable();    
            $table->dateTime("date_emprunt")->useCurrent();
            $table->dateTime("date_retour_prevue")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emprunts');
    }
};
