<x-app-layout>
    <x-slot name="header">Nouvelle demande d'intervention</x-slot>

    <div class="card" style="max-width:640px">
        <div class="card-body">
            <form method="POST" action="{{ route('interventions.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="titre" class="form-label">Titre</label>
                    <input id="titre" name="titre" type="text"
                           class="form-control @error('titre') is-invalid @enderror"
                           value="{{ old('titre') }}" required>
                    @error('titre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description du problème</label>
                    <textarea id="description" name="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="4" required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="priorite" class="form-label">Priorité</label>
                    <select id="priorite" name="priorite"
                            class="form-select @error('priorite') is-invalid @enderror" required>
                        @foreach ($priorites as $priorite)
                            <option value="{{ $priorite }}" @selected(old('priorite', 'Moyenne') === $priorite)>
                                {{ $priorite }}
                            </option>
                        @endforeach
                    </select>
                    @error('priorite')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="id_equipement" class="form-label">Équipement concerné</label>
                    @if ($equipements->isEmpty())
                        <div class="alert alert-warning py-2 mb-0 small">
                            Aucun équipement n'est affecté à votre compte. Vous pouvez toujours créer une demande sans équipement.
                        </div>
                    @else
                        <select id="id_equipement" name="id_equipement"
                                class="form-select @error('id_equipement') is-invalid @enderror">
                            <option value="">Aucun équipement particulier</option>
                            @foreach ($equipements as $equipement)
                                <option value="{{ $equipement->id }}" @selected(old('id_equipement') == $equipement->id)>
                                    {{ $equipement->nom }} — {{ $equipement->code_inventaire }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                    @error('id_equipement')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                @if (auth()->user()->isAdministrateur())
                    <div class="mb-3">
                        <label for="id_technicien" class="form-label">Technicien à affecter (facultatif)</label>
                        <select id="id_technicien" name="id_technicien"
                                class="form-select @error('id_technicien') is-invalid @enderror">
                            <option value="">— À affecter plus tard —</option>
                            @foreach ($techniciens as $technicien)
                                <option value="{{ $technicien->id }}" @selected(old('id_technicien') == $technicien->id)>
                                    {{ $technicien->full_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_technicien')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('interventions.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
