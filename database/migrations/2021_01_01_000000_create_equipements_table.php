<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEquipementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('equipements', function (Blueprint $table) {
            $table->id();
            $table->string('code_inventaire')->unique();
            $table->enum('type_equipement', [
                'Ordinateur portable',
                'Unité centrale',
                'Imprimante',
                'Routeur',
                'Moniteur',
                'Serveur',
                'Onduleur',
                'Téléphone',
                'Autre',
            ]);
            $table->string('marque');
            $table->string('modele');
            $table->string('numero_serie')->nullable();
            $table->date('date_acquisition')->nullable();
            $table->enum('statut', ['En service', 'En panne', 'En maintenance', 'Réformé'])->default('En service');
            $table->unsignedBigInteger('id_utilisateur')->nullable();
            $table->timestamps();

            $table->foreign('id_utilisateur')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('equipements');
    }
}