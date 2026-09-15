<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->enum('priorite', ['Faible', 'Moyenne', 'Haute', 'Critique'])->default('Moyenne');
            $table->enum('statut', ['Ouvert', 'En cours', 'Résolu', 'Fermé'])->default('Ouvert');
            $table->timestamp('date_creation')->useCurrent();
            $table->timestamp('date_resolution')->nullable();
            $table->unsignedBigInteger('id_demandeur');
            $table->unsignedBigInteger('id_technicien')->nullable();
            $table->unsignedBigInteger('id_equipement')->nullable();
            $table->timestamps();

            $table->foreign('id_demandeur')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->foreign('id_technicien')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('id_equipement')
                ->references('id')
                ->on('equipements')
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
        Schema::dropIfExists('tickets');
    }
}