<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', "Plateforme d'intervention et de dépannage informatique") }}</title>
        @if (file_exists(public_path('images/cofat-logo.png')))
            <link rel="icon" type="image/png" href="{{ asset('images/cofat-logo.png') }}">
        @endif
        <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
        <style>
            body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; background: #fff; }
            .card { border: 1px solid #dee2e6; border-radius: 4px; }
        </style>
    </head>
    <body class="bg-white d-flex align-items-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card">
                        <div class="card-body text-center">
                            @if (file_exists(public_path('images/cofat-logo.png')))
                                <img src="{{ asset('images/cofat-logo.png') }}" alt="COFAT" class="mb-3"
                                     style="max-height:72px;max-width:220px;object-fit:contain">
                            @endif
                            <h1 class="h4 mb-2">{{ config('app.name', "Plateforme d'intervention et de dépannage informatique") }}</h1>
                            <p class="text-muted mb-4">Demandes d'intervention, suivi du parc informatique et base de connaissances</p>
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary">Voir le tableau de bord</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary">Se connecter</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    </body>
</html>
