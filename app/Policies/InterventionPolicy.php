<?php

namespace App\Policies;

use App\Models\Intervention;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InterventionPolicy
{
    use HandlesAuthorization;

    /**
     * Les administrateurs consultent toutes les interventions ; les autres
     * utilisateurs ne voient que leur périmètre (filtré dans les contrôleurs).
     */
    public function viewAny(User $user)
    {
        return true;
    }

    /**
     * Accès visible : administrateur, demandeur, ou technicien affecté.
     */
    public function view(User $user, Intervention $intervention)
    {
        return $user->isAdministrateur()
            || $intervention->id_demandeur === $user->id
            || ($user->isTechnicien() && $intervention->id_technicien === $user->id);
    }

    /**
     * Tout utilisateur connecté peut soumettre une demande d'intervention.
     */
    public function create(User $user)
    {
        return true;
    }

    /**
     * Modification : administrateur, ou technicien affecté à l'intervention.
     */
    public function update(User $user, Intervention $intervention)
    {
        return $user->isAdministrateur()
            || ($user->isTechnicien() && $intervention->id_technicien === $user->id);
    }

    /**
     * Suppression : administrateur uniquement.
     */
    public function delete(User $user, Intervention $intervention)
    {
        return $user->isAdministrateur();
    }

    /**
     * Réaffectation : administrateur uniquement.
     */
    public function assign(User $user, Intervention $intervention)
    {
        return $user->isAdministrateur();
    }
}
