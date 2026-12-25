<x-app-layout>
    <x-slot name="header">Modifier — {{ $intervention->titre }}</x-slot>

    @php
        $allowedStatuts = array_merge(
            [$intervention->statut],
            \App\Models\Intervention::TRANSITIONS[$intervention->statut] ?? []
        );
    @endphp

    <div class="card" style="max-width:640px">
        <div class="card-body">
            <form method="POST" action="{{ route('interventions.update', $intervention) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="titre" class="form-label">Titre</label>
                    <input id="titre" name="titre" type="text"
                           class="form-control @error('titre') is-invalid @enderror"
                           value="{{ old('titre', $intervention->titre) }}" required>
                    @error('titre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="4" required>{{ old('description', $intervention->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="priorite" class="form-label">Priorité</label>
                    <select id="priorite" name="priorite"
                            class="form-select @error('priorite') is-invalid @enderror" required>
                        @foreach ($priorites as $priorite)
                            <option value="{{ $priorite }}" @selected(old('priorite', $intervention->priorite) === $priorite)>
                                {{ $priorite }}
                            </option>
                        @endforeach
                    </select>
                    @error('priorite')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="equipement" class="form-label">Équipement</label>
                    <select id="equipement" name="id_equipement"
                            class="form-select @error('id_equipement') is-invalid @enderror">
                        <option value="">— Aucun —</option>
                        @foreach ($equipements as $equipement)
                            <option value="{{ $equipement->id }}"
                                    @selected(old('id_equipement', $intervention->id_equipement) == $equipement->id)>
                                {{ $equipement->nom }} — {{ $equipement->code_inventaire }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_equipement')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="statut" class="form-label">Statut</label>
                    <select id="statut" name="statut"
                            class="form-select @error('statut') is-invalid @enderror" required>
                        @foreach ($allowedStatuts as $statut)
                            <option value="{{ $statut }}" @selected(old('statut', $intervention->statut) === $statut)>
                                {{ $statut }}
                            </option>
                        @endforeach
                    </select>
                    @error('statut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if (auth()->user()->isAdministrateur())
                    <div class="mb-3">
                        <label for="id_technicien" class="form-label">Technicien</label>
                        <select id="id_technicien" name="id_technicien"
                                class="form-select @error('id_technicien') is-invalid @enderror">
                            <option value="">— Non affecté —</option>
                            @foreach ($techniciens as $technicien)
                                <option value="{{ $technicien->id }}"
                                        @selected(old('id_technicien', $intervention->id_technicien) == $technicien->id)>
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
                    <a href="{{ route('interventions.show', $intervention) }}" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
