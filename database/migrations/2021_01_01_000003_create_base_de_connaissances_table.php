<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBaseDeConnaissancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('base_de_connaissances', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('probleme');
            $table->text('solution');
            $table->unsignedBigInteger('id_auteur');
            $table->timestamps();

            $table->foreign('id_auteur')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('base_de_connaissances');
    }
}