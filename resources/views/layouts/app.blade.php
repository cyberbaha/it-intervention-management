<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', "Plateforme d'intervention et de dépannage informatique") }} — {{ $header ?? '' }}</title>

        @if (file_exists(public_path('images/cofat-logo.png')))
            <link rel="icon" type="image/png" href="{{ asset('images/cofat-logo.png') }}">
        @endif

        <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
        <style>
            body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; background: #fff; }
            .card { border: 1px solid #dee2e6; border-radius: 4px; }
            .table td, .table th { padding: 0.45rem 0.6rem; vertical-align: middle; }
            .table th { font-weight: 600; font-size: 0.85rem; }
            .card-body { padding: 1rem; }
            .h1, .h2, .h3, .h4, .h5, .h6 { margin-bottom: 0.5rem; }
            .container { max-width: 1140px; }
            .cofat-logo-nav { height: 32px; width: auto; object-fit: contain; }
        </style>
    </head>
    <body class="bg-white d-flex flex-column min-vh-100">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white border-bottom">
                <div class="container py-2">
                    <h1 class="h5 mb-0">{{ $header }}</h1>
                </div>
            </header>
        @endisset

        <main class="container py-3 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-info" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>

        <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

        @stack('scripts')
    </body>
</html>
