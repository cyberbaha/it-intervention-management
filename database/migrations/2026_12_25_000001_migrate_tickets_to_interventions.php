<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrateTicketsToInterventions extends Migration
{
    /**
     * Convert the legacy ticket/action model into the intervention platform:
     * - tickets become intervention requests (statuses mapped to the new workflow),
     * - legacy action-history rows become intervention_actions,
     * - equipment receives name/category/description,
     * - knowledge-base articles receive a category.
     *
     * @return void
     */
    public function up()
    {
        $hasLegacyActions = Schema::hasTable('interventions');
        $hasLegacyTickets = Schema::hasTable('tickets');

        if ($hasLegacyActions) {
            Schema::rename('interventions', 'legacy_interventions');
        }

        if ($hasLegacyTickets) {
            Schema::rename('tickets', 'legacy_tickets');
        }

        if (! Schema::hasTable('interventions')) {
            Schema::create('interventions', function (Blueprint $table) {
                $table->id();
                $table->string('titre');
                $table->text('description');
                $table->enum('priorite', ['Faible', 'Moyenne', 'Haute', 'Critique'])->default('Moyenne');
                $table->enum('statut', ['En attente', 'En cours', 'Terminée'])->default('En attente');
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

        if (! Schema::hasTable('intervention_actions')) {
            Schema::create('intervention_actions', function (Blueprint $table) {
                $table->id();
                $table->text('description_action');
                $table->timestamp('date_intervention')->useCurrent();
                $table->unsignedBigInteger('id_intervention');
                $table->unsignedBigInteger('id_utilisateur');
                $table->timestamps();

                $table->foreign('id_intervention')
                    ->references('id')
                    ->on('interventions')
                    ->cascadeOnDelete();

                $table->foreign('id_utilisateur')
                    ->references('id')
                    ->on('users')
                    ->restrictOnDelete();
            });
        }

        if ($hasLegacyTickets) {
            DB::table('legacy_tickets')->orderBy('id')->chunkById(500, function ($rows) {
                $insert = [];

                foreach ($rows as $row) {
                    $statut = 'En attente';
                    if ($row->statut === 'En cours') {
                        $statut = 'En cours';
                    } elseif (in_array($row->statut, ['Résolu', 'Fermé'], true)) {
                        $statut = 'Terminée';
                    }

                    $insert[] = [
                        'id' => $row->id,
                        'titre' => $row->titre,
                        'description' => $row->description,
                        'priorite' => $row->priorite,
                        'statut' => $statut,
                        'date_creation' => $row->date_creation,
                        'date_resolution' => $row->date_resolution,
                        'id_demandeur' => $row->id_demandeur,
                        'id_technicien' => $row->id_technicien,
                        'id_equipement' => $row->id_equipement,
                        'created_at' => $row->created_at,
                        'updated_at' => $row->updated_at,
                    ];
                }

                if (! empty($insert)) {
                    DB::table('interventions')->insert($insert);
                }
            });
        }

        if ($hasLegacyActions) {
            DB::table('legacy_interventions')->orderBy('id')->chunkById(500, function ($rows) {
                $insert = [];

                foreach ($rows as $row) {
                    $insert[] = [
                        'id' => $row->id,
                        'description_action' => $row->description_action,
                        'date_intervention' => $row->date_intervention,
                        'id_intervention' => $row->id_ticket,
                        'id_utilisateur' => $row->id_utilisateur,
                        'created_at' => $row->created_at,
                        'updated_at' => $row->updated_at,
                    ];
                }

                if (! empty($insert)) {
                    DB::table('intervention_actions')->insert($insert);
                }
            });

            Schema::drop('legacy_interventions');
        }

        if ($hasLegacyTickets) {
            Schema::drop('legacy_tickets');
        }

        if (! Schema::hasColumn('equipements', 'nom')) {
            Schema::table('equipements', function (Blueprint $table) {
                $table->string('nom')->nullable();
            });
        }

        if (! Schema::hasColumn('equipements', 'categorie')) {
            Schema::table('equipements', function (Blueprint $table) {
                $table->string('categorie')->nullable();
            });
        }

        if (! Schema::hasColumn('equipements', 'description')) {
            Schema::table('equipements', function (Blueprint $table) {
                $table->text('description')->nullable();
            });
        }

        DB::table('equipements')->orderBy('id')->chunkById(500, function ($rows) {
            foreach ($rows as $row) {
                $updates = [];
                if (empty($row->nom)) {
                    $updates['nom'] = trim(($row->marque ?: '') . ' ' . ($row->modele ?: '')) ?: $row->code_inventaire;
                }
                if (empty($row->categorie)) {
                    $updates['categorie'] = $row->type_equipement;
                }
                if (! empty($updates)) {
                    DB::table('equipements')->where('id', $row->id)->update($updates);
                }
            }
        });

        if (! Schema::hasColumn('base_de_connaissances', 'categorie')) {
            Schema::table('base_de_connaissances', function (Blueprint $table) {
                $table->string('categorie')->default('Général');
            });
        }
    }

    /**
     * Best-effort rollback to the legacy ticket/action schema.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('interventions') && ! Schema::hasTable('tickets')) {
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

                $table->foreign('id_demandeur')->references('id')->on('users')->restrictOnDelete();
                $table->foreign('id_technicien')->references('id')->on('users')->nullOnDelete();
                $table->foreign('id_equipement')->references('id')->on('equipements')->nullOnDelete();
            });

            DB::table('interventions')->orderBy('id')->chunkById(500, function ($rows) {
                $insert = [];
                foreach ($rows as $row) {
                    $statut = 'Ouvert';
                    if ($row->statut === 'En cours') {
                        $statut = 'En cours';
                    } elseif ($row->statut === 'Terminée') {
                        $statut = 'Résolu';
                    }

                    $insert[] = [
                        'id' => $row->id,
                        'titre' => $row->titre,
                        'description' => $row->description,
                        'priorite' => $row->priorite,
                        'statut' => $statut,
                        'date_creation' => $row->date_creation,
                        'date_resolution' => $row->date_resolution,
                        'id_demandeur' => $row->id_demandeur,
                        'id_technicien' => $row->id_technicien,
                        'id_equipement' => $row->id_equipement,
                        'created_at' => $row->created_at,
                        'updated_at' => $row->updated_at,
                    ];
                }

                if (! empty($insert)) {
                    DB::table('tickets')->insert($insert);
                }
            });
        }

        $renamedInterventions = false;
        if (Schema::hasTable('interventions') && ! Schema::hasTable('legacy_interventions_requests')) {
            Schema::rename('interventions', 'legacy_interventions_requests');
            $renamedInterventions = true;
        }

        if (Schema::hasTable('intervention_actions') && ! Schema::hasTable('legacy_actions')) {
            Schema::rename('intervention_actions', 'legacy_actions');
        }

        if (! Schema::hasTable('interventions') && Schema::hasTable('tickets')) {
            Schema::create('interventions', function (Blueprint $table) {
                $table->id();
                $table->text('description_action');
                $table->timestamp('date_intervention')->useCurrent();
                $table->unsignedBigInteger('id_ticket');
                $table->unsignedBigInteger('id_utilisateur');
                $table->timestamps();

                $table->foreign('id_ticket')->references('id')->on('tickets')->cascadeOnDelete();
                $table->foreign('id_utilisateur')->references('id')->on('users')->restrictOnDelete();
            });

            if (Schema::hasTable('legacy_actions')) {
                DB::table('legacy_actions')->orderBy('id')->chunkById(500, function ($rows) {
                    $insert = [];
                    foreach ($rows as $row) {
                        $insert[] = [
                            'id' => $row->id,
                            'description_action' => $row->description_action,
                            'date_intervention' => $row->date_intervention,
                            'id_ticket' => $row->id_intervention,
                            'id_utilisateur' => $row->id_utilisateur,
                            'created_at' => $row->created_at,
                            'updated_at' => $row->updated_at,
                        ];
                    }
                    if (! empty($insert)) {
                        DB::table('interventions')->insert($insert);
                    }
                });
            }
        }

        if (Schema::hasTable('legacy_actions')) {
            Schema::drop('legacy_actions');
        }

        if ($renamedInterventions && Schema::hasTable('legacy_interventions_requests')) {
            Schema::drop('legacy_interventions_requests');
        }
    }
}
