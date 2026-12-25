<x-app-layout>
    <x-slot name="header">Modifier l'utilisateur</x-slot>

    <div class="card" style="max-width:560px">
        <div class="card-body">
            <form method="POST" action="{{ route('utilisateurs.update', $utilisateur) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input id="nom" name="nom" type="text"
                           class="form-control @error('nom') is-invalid @enderror"
                           value="{{ old('nom', $utilisateur->nom) }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input id="prenom" name="prenom" type="text"
                           class="form-control @error('prenom') is-invalid @enderror"
                           value="{{ old('prenom', $utilisateur->prenom) }}" required>
                    @error('prenom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input id="email" name="email" type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $utilisateur->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Rôle</label>
                    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror"
                            {{ $utilisateur->id === auth()->id() ? 'disabled' : '' }} required>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" @selected(old('role', $utilisateur->role) === $role)>{{ $role }}</option>
                        @endforeach
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if ($utilisateur->id === auth()->id())
                        <div class="form-text">
                            Vous ne pouvez pas modifier votre propre rôle d'Administrateur.
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="departement" class="form-label">Département</label>
                    <input id="departement" name="departement" type="text"
                           class="form-control @error('departement') is-invalid @enderror"
                           value="{{ old('departement', $utilisateur->departement) }}">
                    @error('departement')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="mot_de_passe" class="form-label">Nouveau mot de passe <span class="text-muted">(laisser vide pour conserver)</span></label>
                    <input id="mot_de_passe" name="mot_de_passe" type="password"
                           class="form-control @error('mot_de_passe') is-invalid @enderror"
                           autocomplete="new-password">
                    @error('mot_de_passe')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="mot_de_passe_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" type="password"
                           class="form-control" autocomplete="new-password">
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('utilisateurs.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
