<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * List all users (admin only).
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($search = trim((string) $request->get('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('departement', 'like', "%{$search}%");
            });
        }

        if ($role = $request->get('role')) {
            $query->where('role', $role);
        }

        $utilisateurs = $query
            ->withCount([
                'interventionsCreated',
                'interventionsAssigned',
                'equipements',
                'actions',
                'baseDeConnaissances',
            ])
            ->orderBy('nom')
            ->paginate(10)
            ->withQueryString();

        return view('utilisateurs.index', [
            'utilisateurs' => $utilisateurs,
            'roles' => Role::values(),
        ]);
    }

    public function create()
    {
        return view('utilisateurs.create', [
            'roles' => Role::values(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'mot_de_passe' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', Rule::in(Role::values())],
            'departement' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create($data);
        $user->markEmailAsVerified();

        return redirect()
            ->route('utilisateurs.index')
            ->with('success', "L'utilisateur a été créé avec succès.");
    }

    public function show(User $utilisateur)
    {
        $utilisateur->load([
            'equipements',
            'interventionsCreated',
            'interventionsAssigned',
            'baseDeConnaissances',
        ]);

        return view('utilisateurs.show', [
            'utilisateur' => $utilisateur,
        ]);
    }

    public function edit(User $utilisateur)
    {
        return view('utilisateurs.edit', [
            'utilisateur' => $utilisateur,
            'roles' => Role::values(),
        ]);
    }

    public function update(Request $request, User $utilisateur)
    {
        $rules = [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($utilisateur->id)],
            'mot_de_passe' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', Rule::in(Role::values())],
            'departement' => ['nullable', 'string', 'max:255'],
        ];

        if ($utilisateur->id === auth()->id()) {
            $rules['role'] = ['nullable', Rule::in(Role::values())];
        }

        $data = $request->validate($rules);

        if (empty($data['role'])) {
            $data['role'] = $utilisateur->role;
        }

        if ($utilisateur->id === auth()->id() && $data['role'] !== Role::ADMIN) {
            return redirect()
                ->back()
                ->withErrors(['role' => "Vous ne pouvez pas retirer votre propre rôle d'Administrateur."])
                ->withInput();
        }

        if (empty($data['mot_de_passe'])) {
            unset($data['mot_de_passe']);
        }

        $utilisateur->update($data);

        return redirect()
            ->route('utilisateurs.index')
            ->with('success', "L'utilisateur a été mis à jour.");
    }

    public function updateRole(Request $request, User $utilisateur)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(Role::values())],
        ]);

        if ($utilisateur->id === auth()->id() && $data['role'] !== Role::ADMIN) {
            return redirect()
                ->route('utilisateurs.index')
                ->with('error', "Vous ne pouvez pas retirer votre propre rôle d'Administrateur.");
        }

        $utilisateur->update(['role' => $data['role']]);

        return redirect()
            ->route('utilisateurs.index')
            ->with('success', "Le rôle de « {$utilisateur->full_name} » a été mis à jour.");
    }

    public function destroy(User $utilisateur)
    {
        if ($utilisateur->id === auth()->id()) {
            return redirect()
                ->route('utilisateurs.index')
                ->with('error', "Vous ne pouvez pas supprimer votre propre compte.");
        }

        try {
            $utilisateur->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('utilisateurs.index')
                ->with('error', "Impossible de supprimer « {$utilisateur->full_name} » : le compte est encore référencé (interventions, équipements, actions).");
        }

        return redirect()
            ->route('utilisateurs.index')
            ->with('success', "L'utilisateur a été supprimé.");
    }
}
