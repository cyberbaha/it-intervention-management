<x-guest-layout>
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Confirmation du mot de passe</h2>
        </div>
        <div class="card-body">
            <p class="text-muted small">
                Cette zone est sécurisée. Veuillez confirmer votre mot de passe avant de continuer.
            </p>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input id="password" name="password" type="password" class="form-control"
                           required autocomplete="current-password">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Confirmer</button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>