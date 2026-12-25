<x-app-layout>
    <x-slot name="header">Modifier l'article</x-slot>

    <div class="card" style="max-width:780px">
        <div class="card-body">
            <form method="POST" action="{{ route('base-connaissance.update', $article) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label for="titre" class="form-label">Titre</label>
                        <input id="titre" name="titre" type="text"
                               class="form-control @error('titre') is-invalid @enderror"
                               value="{{ old('titre', $article->titre) }}" required>
                        @error('titre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="categorie" class="form-label">Catégorie</label>
                        <select id="categorie" name="categorie"
                                class="form-select @error('categorie') is-invalid @enderror" required>
                            @foreach ($categories as $categorie)
                                <option value="{{ $categorie }}" @selected(old('categorie', $article->categorie) === $categorie)>
                                    {{ $categorie }}
                                </option>
                            @endforeach
                        </select>
                        @error('categorie')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="probleme" class="form-label">Description du problème</label>
                        <textarea id="probleme" name="probleme" rows="4"
                                  class="form-control @error('probleme') is-invalid @enderror"
                                  required>{{ old('probleme', $article->probleme) }}</textarea>
                        @error('probleme')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="solution" class="form-label">Solution apportée</label>
                        <textarea id="solution" name="solution" rows="5"
                                  class="form-control @error('solution') is-invalid @enderror"
                                  required>{{ old('solution', $article->solution) }}</textarea>
                        @error('solution')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('base-connaissance.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
