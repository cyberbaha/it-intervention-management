@php
    $categories = $categories ?? $types;
@endphp

<x-app-layout>
    <x-slot name="header">Nouvel équipement</x-slot>

    <div class="card" style="max-width:640px">
        <div class="card-body">
            <form method="POST" action="{{ route('equipements.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom de l'équipement</label>
                    <input id="nom" name="nom" type="text"
                           class="form-control @error('nom') is-invalid @enderror"
                           value="{{ old('nom') }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="categorie" class="form-label">Catégorie</label>
                    <select id="categorie" name="categorie"
                            class="form-select @error('categorie') is-invalid @enderror" required>
                        <option value="">— Choisir —</option>
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie }}" @selected(old('categorie', old('type_equipement')) === $categorie)>{{ $categorie }}</option>
                        @endforeach
                    </select>
                    @error('categorie')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="code_inventaire" class="form-label">Code inventaire</label>
                    <input id="code_inventaire" name="code_inventaire" type="text"
                           class="form-control @error('code_inventaire') is-invalid @enderror"
                           value="{{ old('code_inventaire') }}" required>
                    @error('code_inventaire')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="marque" class="form-label">Marque</label>
                    <input id="marque" name="marque" type="text"
                           class="form-control @error('marque') is-invalid @enderror"
                           value="{{ old('marque') }}" required>
                    @error('marque')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="modele" class="form-label">Modèle</label>
                    <input id="modele" name="modele" type="text"
                           class="form-control @error('modele') is-invalid @enderror"
                           value="{{ old('modele') }}" required>
                    @error('modele')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="numero_serie" class="form-label">N° de série</label>
                    <input id="numero_serie" name="numero_serie" type="text"
                           class="form-control @error('numero_serie') is-invalid @enderror"
                           value="{{ old('numero_serie') }}">
                    @error('numero_serie')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="date_acquisition" class="form-label">Date d'acquisition</label>
                    <input id="date_acquisition" name="date_acquisition" type="date"
                           class="form-control @error('date_acquisition') is-invalid @enderror"
                           value="{{ old('date_acquisition') }}">
                    @error('date_acquisition')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="statut" class="form-label">Statut</label>
                    <select id="statut" name="statut" class="form-select @error('statut') is-invalid @enderror">
                        @foreach ($statuts as $statut)
                            <option value="{{ $statut }}" @selected(old('statut', 'En service') === $statut)>{{ $statut }}</option>
                        @endforeach
                    </select>
                    @error('statut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="id_utilisateur" class="form-label">Affecté à</label>
                    <select id="id_utilisateur" name="id_utilisateur"
                            class="form-select @error('id_utilisateur') is-invalid @enderror">
                        <option value="">— Non affecté —</option>
                        @foreach ($utilisateurs as $utilisateur)
                            <option value="{{ $utilisateur->id }}" @selected(old('id_utilisateur') == $utilisateur->id)>
                                {{ $utilisateur->full_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_utilisateur')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('equipements.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
