<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipement extends Model
{
    use HasFactory;

    /**
     * Catégories d'équipements possibles (module parc informatique).
     *
     * @var array<int, string>
     */
    public const TYPES = [
        'Ordinateur portable',
        'Unité centrale',
        'Imprimante',
        'Routeur',
        'Moniteur',
        'Serveur',
        'Onduleur',
        'Téléphone',
        'Autre',
    ];

    /**
     * Statuts possibles d'un équipement.
     *
     * @var array<int, string>
     */
    public const STATUTS = [
        'En service',
        'En panne',
        'En maintenance',
        'Réformé',
    ];

    protected $fillable = [
        'code_inventaire',
        'nom',
        'categorie',
        'description',
        'type_equipement',
        'marque',
        'modele',
        'numero_serie',
        'date_acquisition',
        'statut',
        'id_utilisateur',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_acquisition' => 'date',
        'id_utilisateur'   => 'integer',
    ];

    /**
     * Keep the legacy NOT NULL column in sync with the canonical categorie
     * field for rows created through the new equipment workflow.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function (Equipement $equipement) {
            if (empty($equipement->type_equipement) && ! empty($equipement->getAttribute('categorie'))) {
                $equipement->type_equipement = $equipement->getAttribute('categorie');
            }
        });
    }

    /**
     * Fallback display name for legacy rows created before the nom column existed.
     */
    public function getNomAttribute($value): string
    {
        if (! empty($value)) {
            return $value;
        }

        $fallback = trim(($this->marque ?: '') . ' ' . ($this->modele ?: ''));

        return $fallback !== '' ? $fallback : (string) $this->code_inventaire;
    }

    /**
     * Fallback category for legacy rows created before the categorie column existed.
     */
    public function getCategorieAttribute($value): string
    {
        return ! empty($value) ? $value : (string) $this->type_equipement;
    }

    // ------------------------------------------------------------------
    // Relationships
    // ------------------------------------------------------------------

    /**
     * The user this equipment is currently assigned to.
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_utilisateur');
    }

    /**
     * All intervention requests referencing this equipment.
     */
    public function interventions(): HasMany
    {
        return $this->hasMany(Intervention::class, 'id_equipement');
    }

    // ------------------------------------------------------------------
    // Suppression
    // ------------------------------------------------------------------

    public function nombreInterventions(): int
    {
        return isset($this->interventions_count) ? (int) $this->interventions_count : $this->interventions()->count();
    }

    public function aDesRessourcesLiees(): bool
    {
        return $this->nombreInterventions() > 0;
    }

    public function resumerDependances(): string
    {
        $n = $this->nombreInterventions();

        return $n > 0 ? $n . ' ' . \Illuminate\Support\Str::plural('intervention', $n) : '';
    }
}
