<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', "Plateforme d'intervention et de dépannage informatique") }}</title>

        @if (file_exists(public_path('images/cofat-logo.png')))
            <link rel="icon" type="image/png" href="{{ asset('images/cofat-logo.png') }}">
        @endif

        <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
        <style>
            body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; background: #fff; }
            .card { border: 1px solid #dee2e6; border-radius: 4px; }
            .cofat-logo-auth { max-height: 76px; max-width: 240px; width: auto; height: auto; object-fit: contain; }
        </style>
    </head>
    <body class="bg-white d-flex align-items-center py-3">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="text-center mb-3">
                        @if (file_exists(public_path('images/cofat-logo.png')))
                            <div class="mb-2">
                                <img src="{{ asset('images/cofat-logo.png') }}" alt="COFAT"
                                     class="cofat-logo-auth">
                            </div>
                        @endif
                        <div class="fw-bold text-dark">{{ config('app.name', "Plateforme d'intervention et de dépannage informatique") }}</div>
                        <div class="text-muted small mt-1">Gestion des interventions et du parc informatique</div>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </div>
        </div>

        <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    </body>
</html>
