<?php

namespace App\Http\Controllers;

use App\Models\Equipement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipementController extends Controller
{
    /**
     * Build the equipment query with the shared search / filters.
     */
    private function queryAvecFiltres(Request $request)
    {
        $query = Equipement::with('utilisateur')->withCount('interventions');

        if ($search = trim((string) $request->get('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('code_inventaire', 'like', "%{$search}%")
                  ->orWhere('categorie', 'like', "%{$search}%")
                  ->orWhere('type_equipement', 'like', "%{$search}%")
                  ->orWhere('marque', 'like', "%{$search}%")
                  ->orWhere('modele', 'like', "%{$search}%")
                  ->orWhere('numero_serie', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($statut = $request->get('statut')) {
            $query->where('statut', $statut);
        }

        $categorie = $request->get('categorie', $request->get('type'));
        if ($categorie) {
            $query->where(function ($q) use ($categorie) {
                $q->where('categorie', $categorie)
                  ->orWhere('type_equipement', $categorie);
            });
        }

        return $query;
    }

    /**
     * List equipment (parc info) — CRUD management (admin only).
     */
    public function index(Request $request)
    {
        $equipements = $this->queryAvecFiltres($request)
            ->orderBy('nom')
            ->paginate(12)
            ->withQueryString();

        return view('equipements.index', [
            'equipements' => $equipements,
            'categories' => Equipement::TYPES,
            'types' => Equipement::TYPES,
            'statuts' => Equipement::STATUTS,
            'canGerer' => true,
        ]);
    }

    /**
     * Read-only list for all authenticated users.
     */
    public function lecture(Request $request)
    {
        $equipements = $this->queryAvecFiltres($request)
            ->orderBy('nom')
            ->paginate(12)
            ->withQueryString();

        return view('equipements.index', [
            'equipements' => $equipements,
            'categories' => Equipement::TYPES,
            'types' => Equipement::TYPES,
            'statuts' => Equipement::STATUTS,
            'canGerer' => false,
        ]);
    }

    /**
     * Show the form to create a new equipment entry.
     */
    public function create()
    {
        return view('equipements.create', [
            'categories' => Equipement::TYPES,
            'types' => Equipement::TYPES,
            'statuts' => Equipement::STATUTS,
            'utilisateurs' => User::orderBy('nom')->get(),
        ]);
    }

    /**
     * Store a newly created equipment entry.
     */
    public function store(Request $request)
    {
        $this->normaliserCategorie($request);

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'categorie' => ['required', Rule::in(Equipement::TYPES)],
            'code_inventaire' => ['required', 'string', 'max:255', 'unique:equipements,code_inventaire'],
            'marque' => ['required', 'string', 'max:255'],
            'modele' => ['required', 'string', 'max:255'],
            'numero_serie' => ['nullable', 'string', 'max:255', 'unique:equipements,numero_serie'],
            'description' => ['nullable', 'string'],
            'date_acquisition' => ['nullable', 'date'],
            'statut' => ['required', Rule::in(Equipement::STATUTS)],
            'id_utilisateur' => ['nullable', 'exists:users,id'],
        ]);

        $data['type_equipement'] = $data['categorie'];

        Equipement::create($data);

        return redirect()->route('equipements.index')
            ->with('success', "L'équipement « {$data['nom']} » a été ajouté au parc.");
    }

    /**
     * Display an individual equipment entry with its intervention history.
     */
    public function show(Equipement $equipement)
    {
        return view('equipements.show', [
            'equipement' => $equipement->load(['utilisateur', 'interventions.technicien']),
            'canGerer' => auth()->user()->isAdministrateur(),
        ]);
    }

    /**
     * Show the form to edit an equipment entry.
     */
    public function edit(Equipement $equipement)
    {
        return view('equipements.edit', [
            'equipement' => $equipement,
            'categories' => Equipement::TYPES,
            'types' => Equipement::TYPES,
            'statuts' => Equipement::STATUTS,
            'utilisateurs' => User::orderBy('nom')->get(),
        ]);
    }

    /**
     * Update the equipment entry.
     */
    public function update(Request $request, Equipement $equipement)
    {
        $this->normaliserCategorie($request);

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'categorie' => ['required', Rule::in(Equipement::TYPES)],
            'code_inventaire' => ['required', 'string', 'max:255', 'unique:equipements,code_inventaire,' . $equipement->id],
            'marque' => ['required', 'string', 'max:255'],
            'modele' => ['required', 'string', 'max:255'],
            'numero_serie' => ['nullable', 'string', 'max:255', Rule::unique('equipements', 'numero_serie')->ignore($equipement->id)],
            'description' => ['nullable', 'string'],
            'date_acquisition' => ['nullable', 'date'],
            'statut' => ['required', Rule::in(Equipement::STATUTS)],
            'id_utilisateur' => ['nullable', 'exists:users,id'],
        ]);

        $data['type_equipement'] = $data['categorie'];

        $equipement->update($data);

        return redirect()->route('equipements.index')
            ->with('success', "L'équipement « {$equipement->nom} » a été mis à jour.");
    }

    /**
     * Delete the equipment entry. Blocked when interventions reference it.
     */
    public function destroy(Equipement $equipement)
    {
        if ($equipement->aDesRessourcesLiees()) {
            return redirect()
                ->back()
                ->with('error', "Impossible de retirer « {$equipement->nom} » du parc : l'équipement est encore lié à des ressources ({$equipement->resumerDependances()}).");
        }

        $nom = $equipement->nom;
        $equipement->delete();

        return redirect()->route('equipements.index')
            ->with('success', "L'équipement « {$nom} » a été retiré du parc.");
    }

    /**
     * Accepte l'ancien champ type_equipement en le faisant correspondre à categorie.
     */
    private function normaliserCategorie(Request $request): void
    {
        if (! $request->filled('categorie') && $request->filled('type_equipement')) {
            $request->merge(['categorie' => $request->input('type_equipement')]);
        }
    }
}
