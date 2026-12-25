<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Equipement;
use App\Models\Intervention;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Statuts métier canoniques des interventions.
     *
     * @var array<int, string>
     */
    public const STATUTS = Intervention::STATUTS;

    /**
     * Libellé affiché sur la carte de synthèse, pour chaque statut métier.
     *
     * @var array<string, string>
     */
    public const LIBELLES = [
        'En attente' => 'En attente',
        'En cours' => 'En cours',
        'Terminée' => 'Terminées',
    ];

    /**
     * Tableau de bord analytique de l'administrateur (route /admin/dashboard).
     */
    public function index()
    {
        $interventionsParStatut = $this->compteursParStatut();

        $statutsInterventions = collect(static::STATUTS)->map(function (string $statut) use ($interventionsParStatut) {
            return [
                'statut'  => $statut,
                'libelle' => static::LIBELLES[$statut] ?? $statut,
                'total'   => (int) $interventionsParStatut[$statut],
            ];
        })->values();

        return view('dashboard.admin', array_merge(
            $this->statsInterventions($interventionsParStatut, $statutsInterventions),
            $this->statsEquipements(),
            $this->statsUtilisateurs(),
            $this->donneesGraphiques()
        ));
    }

    /**
     * Compteurs par statut métier, recalés sur la liste canonique.
     *
     * @return \Illuminate\Support\Collection<string, int>
     */
    protected function compteursParStatut()
    {
        $compteurs = Intervention::query()
            ->groupBy('statut')
            ->selectRaw('statut, count(*) as total')
            ->pluck('total', 'statut');

        return collect(static::STATUTS)->mapWithKeys(function (string $statut) use ($compteurs) {
            return [$statut => (int) ($compteurs[$statut] ?? 0)];
        });
    }

    /**
     * Cartes de synthèse — interventions (compteurs par statut + temps moyen).
     *
     * @param  \Illuminate\Support\Collection<string, int>  $interventionsParStatut
     * @param  \Illuminate\Support\Collection<int, array<string, mixed>>  $statutsInterventions
     * @return array<string, mixed>
     */
    protected function statsInterventions($interventionsParStatut, $statutsInterventions)
    {
        $durations = Intervention::whereNotNull('date_resolution')
            ->whereNotNull('date_creation')
            ->get(['date_creation', 'date_resolution'])
            ->map(function (Intervention $intervention) {
                return $intervention->date_creation->diffInSeconds($intervention->date_resolution) / 3600;
            })
            ->filter(function ($hours) {
                return $hours >= 0;
            });

        $resolutionAvgHours = $durations->isEmpty() ? null : round($durations->avg(), 1);

        return [
            'interventionsParStatut' => $interventionsParStatut,
            'statutsInterventions' => $statutsInterventions,
            'totalInterventions' => (int) array_sum($interventionsParStatut->all()),
            'enAttente' => (int) $interventionsParStatut['En attente'],
            'enCours' => (int) $interventionsParStatut['En cours'],
            'terminees' => (int) $interventionsParStatut['Terminée'],
            'resolutionAvgHours' => $resolutionAvgHours,
        ];
    }

    /**
     * Cartes de synthèse — équipements (nombre total par statut de parc).
     *
     * @return array<string, mixed>
     */
    protected function statsEquipements()
    {
        $parStatut = collect(Equipement::STATUTS)->mapWithKeys(function ($statut) {
            return [$statut => Equipement::where('statut', $statut)->count()];
        });

        return [
            'equipementsParStatut' => $parStatut,
            'totalEquipements' => (int) array_sum($parStatut->all()),
        ];
    }

    /**
     * Cartes de synthèse — utilisateurs (nombre par rôle).
     *
     * @return array<string, mixed>
     */
    protected function statsUtilisateurs()
    {
        $parRole = User::query()
            ->groupBy('role')
            ->selectRaw('role, count(*) as total')
            ->pluck('total', 'role');

        return [
            'utilisateursParRole' => $parRole,
            'totalEmployes' => (int) ($parRole[Role::EMPLOYE] ?? 0),
            'totalTechniciens' => (int) ($parRole[Role::TECHNICIEN] ?? 0),
            'totalAdministrateurs' => (int) ($parRole[Role::ADMIN] ?? 0),
            'totalUtilisateurs' => (int) array_sum($parRole->all()),
        ];
    }

    /**
     * Données des graphiques (départements, statuts, charge techniciens, évolution).
     *
     * @return array<string, mixed>
     */
    protected function donneesGraphiques()
    {
        $interventions = Intervention::with(['demandeur', 'technicien'])->get();

        $parDepartement = $interventions
            ->groupBy(function (Intervention $intervention) {
                return $intervention->demandeur && $intervention->demandeur->departement
                    ? $intervention->demandeur->departement
                    : 'Non renseigné';
            })
            ->map->count()
            ->sortDesc()
            ->map(function ($total, $departement) {
                return ['departement' => $departement, 'total' => $total];
            })
            ->values();

        $parTechnicien = $interventions
            ->where('statut', '<>', 'Terminée')
            ->groupBy(function (Intervention $intervention) {
                return $intervention->technicien ? $intervention->technicien->full_name : 'Non affecté';
            })
            ->map->count()
            ->sortDesc()
            ->map(function ($total, $technicien) {
                return ['technicien' => $technicien, 'total' => $total];
            })
            ->values();

        $evolution = $interventions
            ->groupBy(function (Intervention $intervention) {
                return $intervention->date_creation ? $intervention->date_creation->format('Y-m') : 'Inconnu';
            })
            ->map->count()
            ->sortKeys();

        $evolutionInterventions = $evolution->count() > 1
            ? [
                'labels' => $evolution->keys()->values()->all(),
                'values' => $evolution->values()->all(),
            ]
            : null;

        return [
            'interventionsParDepartement' => $parDepartement,
            'interventionsParTechnicien' => $parTechnicien,
            'evolutionInterventions' => $evolutionInterventions,
        ];
    }
}
