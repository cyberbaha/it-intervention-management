<x-app-layout>
    <x-slot name="header">Base de connaissances — Article</x-slot>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h3 class="h4 mb-1">{{ $article->titre }}</h3>
                    <p class="small text-muted mb-4">
                        @if ($article->categorie)
                            <span class="badge bg-light text-dark border me-2">{{ $article->categorie }}</span>
                        @endif
                        Publié par <strong>{{ $article->auteur->full_name }}</strong>
                        le {{ $article->created_at->format('d/m/Y H:i') }}
                    </p>

                    <h6 class="text-uppercase text-muted small mb-2">Description du problème</h6>
                    <p class="mb-4" style="white-space:pre-line">{{ $article->probleme }}</p>

                    <h6 class="text-uppercase text-muted small mb-2">Solution</h6>
                    <p class="mb-4" style="white-space:pre-line">{{ $article->solution }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    @if (auth()->user()->can('update', $article) || auth()->user()->can('delete', $article))
                        <div class="d-flex flex-column gap-2">
                            @can('update', $article)
                                <a href="{{ route('base-connaissance.edit', $article) }}"
                                   class="btn btn-outline-primary">Modifier</a>
                            @endcan

                            @can('delete', $article)
                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#supprimerArticle{{ $article->id }}">
                                    Supprimer
                                </button>
                            @endcan
                        </div>
                    @endif

                    @if (auth()->user()->can('delete', $article))
                        <div class="modal fade" id="supprimerArticle{{ $article->id }}" tabindex="-1"
                             aria-labelledby="supprimerArticleLabel{{ $article->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="supprimerArticleLabel{{ $article->id }}">
                                            Confirmer la suppression
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                    </div>
                                    <div class="modal-body">
                                        Supprimer définitivement l'article
                                        <strong>{{ $article->titre }}</strong> de la base de connaissances ?
                                        <div class="alert alert-warning mt-3 mb-0">Cette action est irréversible.</div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <form method="POST" action="{{ route('base-connaissance.destroy', $article) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Supprimer</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <hr>
                    <a href="{{ route('base-connaissance.index') }}" class="btn btn-outline-secondary w-100">
                        Retour
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
