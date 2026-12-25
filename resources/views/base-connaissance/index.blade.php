<x-app-layout>
    <x-slot name="header">Base de connaissances</x-slot>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <form method="GET" action="{{ route('base-connaissance.index') }}" class="d-flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="max-width:300px"
                   placeholder="Titre, catégorie, problème, solution...">
            <select name="categorie" class="form-select" style="max-width:220px" aria-label="Filtrer par catégorie">
                <option value="">Toutes les catégories</option>
                @foreach (($categoriesPresentes ?? collect()) as $categorie)
                    <option value="{{ $categorie }}" @selected(request('categorie') === $categorie)>{{ $categorie }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary">Rechercher</button>
            @if (request()->hasAny(['q', 'categorie']))
                <a href="{{ route('base-connaissance.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
            @endif
        </form>

        @can('create', \App\Models\BaseDeConnaissance::class)
            <a href="{{ route('base-connaissance.create') }}" class="btn btn-primary">Nouvel article</a>
        @endcan
    </div>

    <div class="card">
        <div class="list-group list-group-flush">
            @forelse ($articles as $article)
                <a href="{{ route('base-connaissance.show', $article) }}"
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <h6 class="mb-1">
                            {{ $article->titre }}
                            @if ($article->categorie)
                                <span class="badge bg-light text-dark border ms-1">{{ $article->categorie }}</span>
                            @endif
                        </h6>
                        <div class="text-muted small">Problème : {{ Str::limit($article->probleme, 120) }}</div>
                        <div class="text-muted small">
                            Par {{ $article->auteur ? $article->auteur->full_name : '—' }}
                        </div>
                    </div>
                    <span class="text-muted small text-nowrap">{{ $article->created_at->format('d/m/Y') }}</span>
                </a>
            @empty
                <div class="text-muted text-center py-4">Aucun article dans la base de connaissances.</div>
            @endforelse
        </div>
    </div>

    <div class="mt-3">{{ $articles->links() }}</div>
</x-app-layout>
