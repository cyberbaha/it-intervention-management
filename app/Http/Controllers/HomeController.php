<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Role-aware dashboard.
     *
     * - Employé : ses demandes d'intervention + statistiques personnelles.
     * - Technicien : les interventions qui lui sont affectées.
     * - Administrateur : tableau de bord analytique.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isAdministrateur()) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->isTechnicien()) {
            return redirect()->route('interventions.dashboard', $request->query());
        }

        return $this->employeDashboard();
    }

    /**
     * Dashboard Employé : suivi de ses propres demandes d'intervention.
     */
    protected function employeDashboard()
    {
        $user = Auth::user();

        $interventions = Intervention::with(['equipement', 'demandeur'])
            ->where('id_demandeur', $user->id)
            ->orderByDesc('date_creation')
            ->paginate(8);

        $counts = Intervention::where('id_demandeur', $user->id)
            ->groupBy('statut')
            ->selectRaw('statut, count(*) as total')
            ->pluck('total', 'statut');

        $stats = [
            'total' => (int) $counts->sum(),
            'en_attente' => (int) ($counts['En attente'] ?? 0),
            'en_cours' => (int) ($counts['En cours'] ?? 0),
            'terminees' => (int) ($counts['Terminée'] ?? 0),
        ];

        return view('dashboard', compact('interventions', 'stats'));
    }
}
