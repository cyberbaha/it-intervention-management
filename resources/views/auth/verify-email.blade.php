<x-guest-layout>
    <div class="card shadow-sm">
        <div class="card-body">
            <p class="mb-1">
                Merci pour votre inscription ! Avant de commencer, veuillez vérifier votre adresse e-mail
                en cliquant sur le lien que nous venons de vous envoyer. Si vous ne l'avez pas reçu,
                nous pouvons vous en renvoyer un.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success mt-3">
                    Un nouveau lien de vérification a été envoyé à l'adresse fournie lors de l'inscription.
                </div>
            @endif

            <div class="d-flex align-items-center justify-content-between mt-4">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Renvoyer l'e-mail de vérification</button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link">Se déconnecter</button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>