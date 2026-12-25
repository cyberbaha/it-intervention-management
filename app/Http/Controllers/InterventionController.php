<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Equipement;
use App\Models\Intervention;
use App\Models\InterventionAction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InterventionController extends Controller
{
    public const PRIORITES = Intervention::PRIORITES;

    public const STATUTS = Intervention::STATUTS;

    public const TRANSITIONS = Intervention::TRANSITIONS;

    /**
     * Mes demandes d'intervention : l'utilisateur connecté suit ses propres demandes.
     */
    public function index(Request $request)
    {
        $query = Intervention::with(['demandeur', 'technicien', 'equipement'])
            ->where('id_demandeur', auth()->id());

        if ($statut = $request->get('statut')) {
            $query->where('statut', $statut);
        }

        if ($priorite = $request->get('priorite')) {
            $query->where('priorite', $priorite);
        }

        if ($q = trim((string) $request->get('q'))) {
            $query->where(function ($sq) use ($q) {
                $sq->where('titre', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        $sort = in_array($request->get('sort'), ['asc', 'desc'], true) ? $request->get('sort') : 'desc';

        $interventions = $query->orderBy('date_creation', $sort)->paginate(10)->withQueryString();

        return view('interventions.index', [
            'interventions' => $interventions,
            'priorites' => static::PRIORITES,
            'statuts' => static::STATUTS,
            'sort' => $sort,
        ]);
    }

    /**
     * Tableau de bord Technicien : interventions assignées et statistiques.
     */
    public function dashboard(Request $request)
    {
        $user = auth()->user();

        $baseQuery = Intervention::where('id_technicien', $user->id);
        $counts = (clone $baseQuery)
            ->groupBy('statut')
            ->selectRaw('statut, count(*) as total')
            ->pluck('total', 'statut');

        $stats = [
            'total' => (int) $counts->sum(),
            'en_attente' => (int) ($counts['En attente'] ?? 0),
            'en_cours' => (int) ($counts['En cours'] ?? 0),
            'terminees' => (int) ($counts['Terminée'] ?? 0),
        ];

        $query = (clone $baseQuery)->with(['demandeur', 'technicien', 'equipement']);

        if ($statut = $request->get('statut')) {
            $query->where('statut', $statut);
        }

        if ($priorite = $request->get('priorite')) {
            $query->where('priorite', $priorite);
        }

        $sort = in_array($request->get('sort'), ['date_asc', 'date_desc', 'priorite'], true)
            ? $request->get('sort')
            : 'date_desc';

        if ($sort === 'priorite') {
            $query->orderByRaw("CASE priorite WHEN 'Critique' THEN 1 WHEN 'Haute' THEN 2 WHEN 'Moyenne' THEN 3 ELSE 4 END")
                ->orderByDesc('date_creation');
        } else {
            $query->orderBy('date_creation', $sort === 'date_asc' ? 'asc' : 'desc');
        }

        $interventions = $query->paginate(10)->withQueryString();

        return view('interventions.dashboard', [
            'interventions' => $interventions,
            'stats' => $stats,
            'priorites' => static::PRIORITES,
            'statuts' => static::STATUTS,
            'sort' => $sort,
        ]);
    }

    /**
     * Supervision Administrateur : toutes les interventions, filtres et compteurs.
     */
    public function adminIndex(Request $request)
    {
        $query = Intervention::with(['demandeur', 'technicien', 'equipement']);

        if ($statut = $request->get('statut')) {
            $query->where('statut', $statut);
        }

        if ($priorite = $request->get('priorite')) {
            $query->where('priorite', $priorite);
        }

        if ($technicien = $request->get('technicien')) {
            if ($technicien === 'none') {
                $query->whereNull('id_technicien');
            } else {
                $query->where('id_technicien', $technicien);
            }
        }

        if ($departement = $request->get('departement')) {
            $query->whereHas('demandeur', function ($q) use ($departement) {
                $q->where('departement', $departement);
            });
        }

        if ($q = trim((string) $request->get('q'))) {
            $query->where(function ($sq) use ($q) {
                $sq->where('titre', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        $interventions = $query->orderByDesc('date_creation')->paginate(10)->withQueryString();

        $counts = Intervention::query()
            ->groupBy('statut')
            ->selectRaw('statut, count(*) as total')
            ->pluck('total', 'statut');

        return view('interventions.supervision', [
            'interventions' => $interventions,
            'priorites' => static::PRIORITES,
            'statuts' => static::STATUTS,
            'techniciens' => User::where('role', Role::TECHNICIEN)->orderBy('nom')->get(),
            'departements' => User::query()
                ->whereNotNull('departement')
                ->where('departement', '<>', '')
                ->distinct()
                ->orderBy('departement')
                ->pluck('departement'),
            'counts' => $counts,
        ]);
    }

    /**
     * Formulaire de nouvelle demande d'intervention.
     */
    public function create()
    {
        $user = auth()->user();

        $equipements = $user->isAdministrateur()
            ? Equipement::orderBy('nom')->get()
            : Equipement::where('id_utilisateur', $user->id)->orderBy('nom')->get();

        return view('interventions.create', [
            'priorites' => static::PRIORITES,
            'equipements' => $equipements,
            'techniciens' => User::where('role', Role::TECHNICIEN)->orderBy('nom')->get(),
        ]);
    }

    /**
     * Enregistre une nouvelle demande d'intervention (statut initial « En attente »).
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $equipementRule = ['nullable'];
        if ($user->isAdministrateur()) {
            $equipementRule[] = 'exists:equipements,id';
        } else {
            $equipementRule[] = Rule::exists('equipements', 'id')->where('id_utilisateur', $user->id);
        }

        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priorite' => ['required', Rule::in(static::PRIORITES)],
            'id_equipement' => $equipementRule,
            'id_technicien' => $user->isAdministrateur()
                ? ['nullable', Rule::exists('users', 'id')->where('role', Role::TECHNICIEN)]
                : ['exclude'],
        ]);

        $data['statut'] = 'En attente';
        $data['id_demandeur'] = $user->id;
        $data['date_resolution'] = null;
        $data['date_creation'] = now();

        $intervention = Intervention::create($data);

        return redirect()->route('interventions.show', $intervention)
            ->with('success', "La demande d'intervention « {$intervention->titre} » a été enregistrée.");
    }

    /**
     * Fiche d'une intervention (avec historique des actions).
     */
    public function show(Intervention $intervention)
    {
        $this->authorize('view', $intervention);

        $intervention->load([
            'demandeur',
            'technicien',
            'equipement',
            'actions.utilisateur',
            'actions' => function ($q) {
                $q->orderBy('date_intervention');
            },
        ]);

        return view('interventions.show', [
            'intervention' => $intervention,
            'actions' => $intervention->actions,
            'priorites' => static::PRIORITES,
            'statuts' => static::STATUTS,
            'techniciens' => User::where('role', Role::TECHNICIEN)->orderBy('nom')->get(),
        ]);
    }

    /**
     * Formulaire de modification (technicien affecté / administrateur).
     */
    public function edit(Intervention $intervention)
    {
        $this->authorize('update', $intervention);

        return view('interventions.edit', [
            'intervention' => $intervention,
            'priorites' => static::PRIORITES,
            'statuts' => static::STATUTS,
            'equipements' => Equipement::orderBy('nom')->get(),
            'techniciens' => User::where('role', Role::TECHNICIEN)->orderBy('nom')->get(),
        ]);
    }

    /**
     * Met à jour l'intervention en respectant le workflow des statuts.
     */
    public function update(Request $request, Intervention $intervention)
    {
        $this->authorize('update', $intervention);

        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priorite' => ['required', Rule::in(static::PRIORITES)],
            'statut' => ['required', Rule::in(static::STATUTS)],
            'id_equipement' => ['nullable', 'exists:equipements,id'],
            'id_technicien' => $request->user()->isAdministrateur()
                ? ['nullable', Rule::exists('users', 'id')->where('role', Role::TECHNICIEN)]
                : ['exclude'],
        ]);

        if ($data['statut'] !== $intervention->statut) {
            $allowed = static::TRANSITIONS[$intervention->statut] ?? [];
            if (! in_array($data['statut'], $allowed, true)) {
                throw ValidationException::withMessages([
                    'statut' => sprintf(
                        'Transition de statut non autorisée : de « %s » vers « %s ».',
                        $intervention->statut,
                        $data['statut']
                    ),
                ]);
            }
        }

        $data['date_resolution'] = $data['statut'] === 'Terminée'
            ? ($intervention->date_resolution ?? now())
            : null;

        $intervention->update($data);

        return redirect()->route('interventions.show', $intervention)
            ->with('success', "L'intervention « {$intervention->titre} » a été mise à jour.");
    }

    /**
     * Change le statut selon les transitions autorisées.
     */
    public function changeStatut(Request $request, Intervention $intervention)
    {
        $this->authorize('update', $intervention);

        $next = (string) $request->input('statut');
        $allowed = static::TRANSITIONS[$intervention->statut] ?? [];

        if (! in_array($next, $allowed, true)) {
            return back()->with('error', sprintf(
                "Transition de statut non autorisée : une intervention « %s » ne peut pas passer directement à « %s » (étapes autorisées : %s).",
                $intervention->statut,
                $next,
                $allowed ? implode(', ', $allowed) : 'aucune, l\'intervention est terminée'
            ));
        }

        $data = ['statut' => $next];
        if ($next === 'Terminée') {
            $data['date_resolution'] = $intervention->date_resolution ?? now();
        }

        $intervention->update($data);

        return redirect()->route('interventions.show', $intervention)
            ->with('success', "L'intervention est passée au statut « {$next} ».");
    }

    /**
     * Réaffecte l'intervention à un technicien (administrateur).
     */
    public function reassigner(Request $request, Intervention $intervention)
    {
        $this->authorize('assign', $intervention);

        $data = $request->validate([
            'id_technicien' => ['nullable', Rule::exists('users', 'id')->where('role', Role::TECHNICIEN)],
        ]);

        $intervention->update([
            'id_technicien' => ! empty($data['id_technicien']) ? $data['id_technicien'] : null,
        ]);

        return back()->with('success', "La demande d'intervention #{$intervention->id} a été réaffectée.");
    }

    /**
     * Supprime une intervention et ses actions (administrateur).
     */
    public function destroy(Intervention $intervention)
    {
        $this->authorize('delete', $intervention);

        $titre = $intervention->titre;
        $intervention->actions()->delete();
        $intervention->delete();

        return redirect()->route('interventions.index')
            ->with('success', "La demande d'intervention « {$titre} » a été supprimée.");
    }

    /**
     * Ajoute une action technique à une intervention (technicien affecté / admin).
     */
    public function storeAction(Request $request, Intervention $intervention)
    {
        $this->authorize('update', $intervention);

        $data = $request->validate([
            'description_action' => ['required', 'string'],
            'date_intervention' => ['nullable', 'date'],
        ]);

        $data['id_intervention'] = $intervention->id;
        $data['id_utilisateur'] = auth()->id();
        $data['date_intervention'] = $data['date_intervention'] ?? now();

        InterventionAction::create($data);

        return redirect()->route('interventions.show', $intervention)
            ->with('success', 'Action technique enregistrée.');
    }
}
