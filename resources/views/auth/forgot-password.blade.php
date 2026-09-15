<x-guest-layout>
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Mot de passe oublié</h2>
        </div>
        <div class="card-body">
            <p class="text-muted small">
                Oublié votre mot de passe ? Indiquez votre adresse e-mail et nous vous enverrons un lien de réinitialisation.
            </p>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input id="email" name="email" type="email" class="form-control"
                           value="{{ old('email') }}" required autofocus>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Envoyer le lien</button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>