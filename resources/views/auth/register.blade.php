<x-guest-layout>
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Créer un compte</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input id="prenom" name="prenom" type="text" class="form-control"
                               value="{{ old('prenom') }}" required autofocus autocomplete="given-name">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input id="nom" name="nom" type="text" class="form-control"
                               value="{{ old('nom') }}" required autocomplete="family-name">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input id="email" name="email" type="email" class="form-control"
                           value="{{ old('email') }}" required autocomplete="username">
                </div>

                <div class="mb-3">
                    <label for="departement" class="form-label">Département <span class="text-muted">(optionnel)</span></label>
                    <input id="departement" name="departement" type="text" class="form-control"
                           value="{{ old('departement') }}">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input id="password" name="password" type="password" class="form-control"
                           required autocomplete="new-password">
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control"
                           required autocomplete="new-password">
                </div>

                <div class="d-flex align-items-center justify-content-end mt-4">
                    <a class="small me-3" href="{{ route('login') }}">Déjà inscrit ?</a>
                    <button type="submit" class="btn btn-primary">S'inscrire</button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>