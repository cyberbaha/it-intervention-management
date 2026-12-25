<x-app-layout>
    <x-slot name="header">Gestion des utilisateurs</x-slot>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
        <form method="GET" action="{{ route('utilisateurs.index') }}" class="d-flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="max-width:260px"
                   placeholder="Rechercher un utilisateur...">
            <select name="role" class="form-select form-select-sm" style="max-width:190px" aria-label="Filtrer par rôle">
                <option value="">Tous les rôles</option>
                @foreach ($roles as $role)
                    <option value="{{ $role }}" @selected(request('role') === $role)>{{ $role }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-primary">Filtrer</button>
            @if (request()->hasAny(['q', 'role']))
                <a href="{{ route('utilisateurs.index') }}" class="btn btn-sm btn-outline-secondary">Réinitialiser</a>
            @endif
        </form>

        <a href="{{ route('utilisateurs.create') }}" class="btn btn-sm btn-primary">
            Nouvel utilisateur
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>E-mail</th>
                        <th>Rôle</th>
                        <th>Département</th>
                        <th>Créé le</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($utilisateurs as $utilisateur)
                        <tr>
                            <td>{{ $utilisateur->full_name }}</td>
                            <td>{{ $utilisateur->email }}</td>
                            <td style="min-width:190px">
                                <div class="d-flex align-items-center gap-2">
                                    <x-role-badge :role="$utilisateur->role" />
                                    @if ($utilisateur->id === auth()->id())
                                        <span class="small text-muted">(vous)</span>
                                    @else
                                        <form method="POST" action="{{ route('utilisateurs.role', $utilisateur) }}"
                                              class="d-inline-flex" title="Changer le rôle">
                                            @csrf
                                            @method('PUT')
                                            <select name="role" class="form-select form-select-sm change-role-select"
                                                    aria-label="Changer le rôle de {{ $utilisateur->full_name }}">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role }}" @selected($utilisateur->role === $role)>{{ $role }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $utilisateur->departement ?: '—' }}</td>
                            <td class="text-nowrap">{{ $utilisateur->created_at ? $utilisateur->created_at->format('d/m/Y') : '—' }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end align-items-center gap-1 flex-wrap">
                                    <a href="{{ route('utilisateurs.show', $utilisateur) }}" class="btn btn-sm btn-outline-secondary">Voir</a>
                                    <a href="{{ route('utilisateurs.edit', $utilisateur) }}" class="btn btn-sm btn-outline-primary">Modifier</a>

                                    @if ($utilisateur->id !== auth()->id())
                                        @if ($utilisateur->aDesRessourcesLiees())
                                            <button type="button" class="btn btn-sm btn-outline-danger" disabled
                                                    title="Suppression impossible : le compte est référencé par d'autres ressources.">
                                                Supprimer
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                                    data-bs-target="#deleteUtilisateur{{ $utilisateur->id }}">
                                                Supprimer
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Aucun utilisateur trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-2">
        {{ $utilisateurs->links() }}
    </div>

    @foreach ($utilisateurs as $utilisateur)
        @if ($utilisateur->id !== auth()->id() && ! $utilisateur->aDesRessourcesLiees())
            <div class="modal fade" id="deleteUtilisateur{{ $utilisateur->id }}" tabindex="-1"
                 aria-labelledby="deleteUtilisateurLabel{{ $utilisateur->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteUtilisateurLabel{{ $utilisateur->id }}">Confirmer la suppression</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            Supprimer définitivement le compte de
                            <strong>{{ $utilisateur->full_name }}</strong> ({{ $utilisateur->email }}) ?
                            <div class="alert alert-warning mt-3 mb-0">
                                Cette action est irréversible.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                            <form method="POST" action="{{ route('utilisateurs.destroy', $utilisateur) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    @push('scripts')
        <script>
            document.querySelectorAll('.change-role-select').forEach(function (select) {
                select.addEventListener('change', function () {
                    select.closest('form').submit();
                });
            });
        </script>
    @endpush
</x-app-layout>
