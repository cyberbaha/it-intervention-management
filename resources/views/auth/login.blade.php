<x-guest-layout>
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Connexion</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input id="email" name="email" type="email" class="form-control"
                           value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input id="password" name="password" type="password" class="form-control"
                           required autocomplete="current-password">
                </div>

                <div class="form-check mb-3">
                    <input id="remember_me" name="remember" type="checkbox" class="form-check-input">
                    <label for="remember_me" class="form-check-label">Se souvenir de moi</label>
                </div>

                <div class="d-flex align-items-center justify-content-between">
                    <a class="small" href="{{ route('register') }}">Pas encore de compte ?</a>

                    @if (Route::has('password.request'))
                        <a class="small" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                    @endif
                </div>

                <div class="mt-3 d-grid">
                    <button type="submit" class="btn btn-primary">Se connecter</button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>