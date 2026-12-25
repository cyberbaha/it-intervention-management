<?php

namespace App\Policies;

use App\Models\BaseDeConnaissance;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BaseDeConnaissancePolicy
{
    use HandlesAuthorization;

    /**
     * Tout utilisateur connecté consulte la base de connaissances.
     */
    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, BaseDeConnaissance $article)
    {
        return true;
    }

    /**
     * La gestion de la base de connaissances est réservée à l'administrateur.
     */
    public function create(User $user)
    {
        return $user->isAdministrateur();
    }

    public function update(User $user, BaseDeConnaissance $article)
    {
        return $user->isAdministrateur();
    }

    public function delete(User $user, BaseDeConnaissance $article)
    {
        return $user->isAdministrateur();
    }
}
